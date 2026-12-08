<?php
/**
 * Public form endpoints: viewing bookings and valuation requests.
 *
 *   POST /wp-json/seaward/v1/viewings
 *   POST /wp-json/seaward/v1/valuations
 *
 * Anyone may post (visitors are not logged in), so instead of a capability
 * check each request has to pass four gates, in this order:
 * 1. Nonce:      an X-WP-Nonce header for 'wp_rest', printed into the page. Core
 *                only checks it when there is a login cookie, so we always do.
 * 2. Schema:     every field is declared in get_args() with a type, limits and a
 *                sanitize/validate callback. WordPress rejects bad input with a
 *                400 before our callback runs. (Sanitise early.)
 * 3. Honeypot:   a hidden "website" field people never fill in. If a bot fills
 *                it, we answer "success" and save nothing, so it learns nothing.
 * 4. Rate limit: a few posts per IP per quarter hour, counted in a transient.
 *
 * Saved as private posts (sw_viewing, sw_valuation: admin only, not in REST)
 * and emailed with wp_mail (Mailpit catches it locally). Output is escaped
 * where it is shown: wp-admin escapes titles, emails are plain text.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers and handles the two form routes.
 */
final class Seaward_Enquiries {

	const NAMESPACE = 'seaward/v1';

	/** Posts allowed per IP per window, per route. */
	const RATE_LIMIT = 5;

	/** The rate-limit window, in seconds. */
	const RATE_WINDOW = 15 * MINUTE_IN_SECONDS;

	/**
	 * Hook in.
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Declare both routes and their fields.
	 */
	public function register_routes(): void {
		$person = array(
			'name'    => array(
				'type'              => 'string',
				'required'          => true,
				'minLength'         => 2,
				'maxLength'         => 80,
				'sanitize_callback' => 'sanitize_text_field',
			),
			'mobile'  => array(
				'type'              => 'string',
				'required'          => true,
				'sanitize_callback' => array( __CLASS__, 'sanitize_mobile' ),
				'validate_callback' => array( __CLASS__, 'validate_mobile' ),
			),
			// The honeypot. Empty for people; see handle_*().
			'website' => array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			),
		);

		register_rest_route(
			self::NAMESPACE,
			'/viewings',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_viewing' ),
				'permission_callback' => array( __CLASS__, 'check_nonce' ),
				'args'                => $person + array(
					'property_id' => array(
						'type'              => 'integer',
						'required'          => true,
						'minimum'           => 1,
						'validate_callback' => array( __CLASS__, 'validate_property' ),
					),
					'date'        => array(
						'type'     => 'string',
						'required' => true,
						'pattern'  => '^\d{4}-\d{2}-\d{2}$',
					),
					'time'        => array(
						'type'     => 'string',
						'required' => true,
						'pattern'  => '^\d{2}:\d{2}$',
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/valuations',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_valuation' ),
				'permission_callback' => array( __CLASS__, 'check_nonce' ),
				'args'                => $person + array(
					'email'   => array(
						'type'              => 'string',
						'default'           => '',
						'maxLength'         => 120,
						'sanitize_callback' => 'sanitize_email',
						'validate_callback' => static fn( $value ): bool => '' === $value || is_email( $value ),
					),
					'area'    => array(
						'type'              => 'string',
						'required'          => true,
						'sanitize_callback' => 'sanitize_title',
						'validate_callback' => static fn( $value ): bool => is_string( $value ) && (bool) term_exists( sanitize_title( $value ), 'sw_area' ),
					),
					'type'    => array(
						'type'     => 'string',
						'required' => true,
						'enum'     => array( 'house', 'apartment', 'commercial' ),
					),
					'address' => array(
						'type'              => 'string',
						'default'           => '',
						'maxLength'         => 160,
						'sanitize_callback' => 'sanitize_text_field',
					),
					'notes'   => array(
						'type'              => 'string',
						'default'           => '',
						'maxLength'         => 800,
						'sanitize_callback' => 'sanitize_textarea_field',
					),
				),
			)
		);
	}

	/**
	 * What the forms' shared view code (src/shared/enquiry.js) needs. Called
	 * from each form block's render.php.
	 *
	 * The nonce is printed into the page, so a full-page cache must not serve
	 * it for longer than a nonce lives (12 to 24 hours), or forms would fail.
	 */
	public static function client_state(): void {
		wp_interactivity_state(
			'seaward',
			array(
				'enquiry' => array(
					'root'  => esc_url_raw( rest_url( self::NAMESPACE . '/' ) ),
					'nonce' => wp_create_nonce( 'wp_rest' ),
					'i18n'  => array(
						'pickTime' => __( 'Please pick a time.', 'seaward' ),
						'failed'   => __( 'Sorry, that didn’t go through. Please try again.', 'seaward' ),
						'offline'  => __( 'We couldn’t reach the server. Check your connection and try again.', 'seaward' ),
					),
				),

			)
		);
	}

	/**
	 * Gate 1: the request must carry a valid 'wp_rest' nonce from our page.
	 *
	 * @param WP_REST_Request $request The request.
	 * @return true|WP_Error
	 */
	public static function check_nonce( WP_REST_Request $request ) {
		$nonce = (string) $request->get_header( 'X-WP-Nonce' );
		if ( wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return true;
		}
		return new WP_Error(
			'seaward_bad_nonce',
			__( 'This page has expired. Please refresh it and try again.', 'seaward' ),
			array( 'status' => 403 )
		);
	}

	/**
	 * Book a viewing.
	 *
	 * @param WP_REST_Request $request Validated, sanitised request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_viewing( WP_REST_Request $request ) {
		$done = __( 'Thanks, your viewing request is in.', 'seaward' );
		if ( '' !== $request['website'] ) {
			return self::fake_success( $done ); // Gate 3: a bot.
		}
		$limited = self::rate_limit( 'viewings' ); // Gate 4.
		if ( is_wp_error( $limited ) ) {
			return $limited;
		}

		$property_id = (int) $request['property_id'];
		$date        = $request['date'];
		$time        = $request['time'];

		// Only slots the page offered, and still free. Two people racing for
		// one slot in the same second could both get it; the agent sorts that out.
		if ( ! Seaward_Viewing_Slots::is_open( $property_id, $date, $time ) ) {
			return new WP_Error(
				'seaward_slot_taken',
				__( 'Sorry, that time has just gone. Please pick another.', 'seaward' ),
				array( 'status' => 409 )
			);
		}

		$property = get_the_title( $property_id );
		$when     = self::when( $date, $time );
		$id       = wp_insert_post(
			array(
				'post_type'   => 'sw_viewing',
				'post_status' => 'private',
				/* translators: 1: visitor's name, 2: property title, 3: date and time. */
				'post_title'  => sprintf( __( '%1$s · %2$s · %3$s', 'seaward' ), $request['name'], $property, $when ),
				'meta_input'  => array(
					'property_id' => $property_id,
					'slot'        => "$date $time",
					'name'        => $request['name'],
					'mobile'      => $request['mobile'],
				),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return self::save_failed();
		}

		// Tell the listing's agent; the office if the agent has no email.
		$agent_id = (int) get_post_meta( $property_id, 'agent_id', true );
		$to       = $agent_id ? (string) get_post_meta( $agent_id, 'email', true ) : '';
		wp_mail(
			is_email( $to ) ? $to : (string) get_option( 'admin_email' ),
			/* translators: 1: property title, 2: date and time. */
			sprintf( __( 'Viewing request: %1$s, %2$s', 'seaward' ), $property, $when ),
			implode(
				"\n",
				array(
					/* translators: %s: property title. */
					sprintf( __( 'Property: %s', 'seaward' ), $property ),
					/* translators: %s: date and time. */
					sprintf( __( 'When: %s', 'seaward' ), $when ),
					/* translators: %s: visitor's name. */
					sprintf( __( 'Name: %s', 'seaward' ), $request['name'] ),
					/* translators: %s: visitor's mobile number. */
					sprintf( __( 'Mobile: %s', 'seaward' ), $request['mobile'] ),
					'',
					get_permalink( $property_id ),
					admin_url( 'post.php?post=' . $id . '&action=edit' ),
				)
			)
		);

		$agent = $agent_id ? get_the_title( $agent_id ) : __( 'Your agent', 'seaward' );
		return new WP_REST_Response(
			array(
				'ok'      => true,
				'message' => sprintf(
					/* translators: 1: date and time, 2: agent's name. */
					__( 'You’re pencilled in for %1$s. %2$s will WhatsApp you to confirm.', 'seaward' ),
					$when,
					$agent
				),
			),
			201
		);
	}

	/**
	 * Request a valuation.
	 *
	 * @param WP_REST_Request $request Validated, sanitised request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_valuation( WP_REST_Request $request ) {
		$done = __( 'Thanks, an agent will be in touch within one working day.', 'seaward' );
		if ( '' !== $request['website'] ) {
			return self::fake_success( $done );
		}
		$limited = self::rate_limit( 'valuations' );
		if ( is_wp_error( $limited ) ) {
			return $limited;
		}

		$area  = get_term_by( 'slug', $request['area'], 'sw_area' );
		$area  = $area ? $area->name : $request['area'];
		$facts = array(
			/* translators: %s: visitor's name. */
			sprintf( __( 'Name: %s', 'seaward' ), $request['name'] ),
			/* translators: %s: visitor's mobile number. */
			sprintf( __( 'Mobile: %s', 'seaward' ), $request['mobile'] ),
			/* translators: %s: visitor's email address. */
			sprintf( __( 'Email: %s', 'seaward' ), $request['email'] ? $request['email'] : '-' ),
			/* translators: %s: area name. */
			sprintf( __( 'Area: %s', 'seaward' ), $area ),
			/* translators: %s: property type. */
			sprintf( __( 'Type: %s', 'seaward' ), $request['type'] ),
			/* translators: %s: street address. */
			sprintf( __( 'Address: %s', 'seaward' ), $request['address'] ? $request['address'] : '-' ),
			'',
			$request['notes'],
		);

		$id = wp_insert_post(
			array(
				'post_type'   => 'sw_valuation',
				'post_status' => 'private',
				/* translators: 1: visitor's name, 2: area name. */
				'post_title'  => sprintf( __( '%1$s · %2$s', 'seaward' ), $request['name'], $area ),
				'meta_input'  => array(
					'name'    => $request['name'],
					'mobile'  => $request['mobile'],
					'email'   => $request['email'],
					'area'    => $request['area'],
					'type'    => $request['type'],
					'address' => $request['address'],
					'notes'   => $request['notes'],
				),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return self::save_failed();
		}

		wp_mail(
			(string) get_option( 'admin_email' ),
			/* translators: %s: area name. */
			sprintf( __( 'Valuation request: %s', 'seaward' ), $area ),
			implode( "\n", $facts ) . "\n\n" . admin_url( 'post.php?post=' . $id . '&action=edit' ),
			$request['email'] ? array( 'Reply-To: ' . $request['email'] ) : array()
		);

		return new WP_REST_Response(
			array(
				'ok'      => true,
				'message' => $done,
			),
			201
		);
	}

	/**
	 * Keep digits and a leading +, e.g. "082 000 0000" -> "0820000000".
	 *
	 * @param mixed $value Raw value.
	 */
	public static function sanitize_mobile( $value ): string {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';
		return ( str_starts_with( $value, '+' ) ? '+' : '' ) . preg_replace( '/\D/', '', $value );
	}

	/**
	 * A South African mobile number: 06x/07x/08x, local or +27.
	 *
	 * @param mixed $value Raw value (validation runs before sanitising).
	 * @return true|WP_Error
	 */
	public static function validate_mobile( $value ) {
		if ( preg_match( '/^(?:\+27|0)[678]\d{8}$/', self::sanitize_mobile( $value ) ) ) {
			return true;
		}
		return new WP_Error( 'seaward_bad_mobile', __( 'Please enter a South African mobile number, e.g. 082 000 0000.', 'seaward' ) );
	}

	/**
	 * The property must be a published listing.
	 *
	 * @param mixed $value Raw value.
	 */
	public static function validate_property( $value ): bool {
		$id = absint( $value );
		return $id && 'sw_property' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	}

	/**
	 * Gate 4: count this request against the visitor's IP.
	 *
	 * REMOTE_ADDR only: X-Forwarded-For is set by the client and easy to fake.
	 * Behind a trusted proxy, swap in the header that proxy sets. The IP is
	 * hashed, so no raw IPs are stored.
	 *
	 * @param string $route Route name, so each form has its own budget.
	 * @return true|WP_Error
	 */
	private static function rate_limit( string $route ) {
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key   = 'seaward_rl_' . substr( wp_hash( $route . '|' . $ip ), 0, 20 );
		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_LIMIT ) {
			return new WP_Error(
				'seaward_rate_limited',
				__( 'You’ve sent a few already. Please try again in a little while, or call us.', 'seaward' ),
				array( 'status' => 429 )
			);
		}
		set_transient( $key, $count + 1, self::RATE_WINDOW );
		return true;
	}

	/**
	 * Date and time for people, in Cape Town time, e.g. "Tuesday 9 December at 10:00".
	 *
	 * @param string $date Y-m-d.
	 * @param string $time H:i.
	 */
	private static function when( string $date, string $time ): string {
		$zone = new DateTimeZone( Seaward_Viewing_Slots::TIMEZONE );
		$at   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', "$date $time", $zone );
		/* translators: 1: day and date, e.g. "Tuesday 9 December", 2: time, e.g. 10:00. */
		return sprintf( __( '%1$s at %2$s', 'seaward' ), wp_date( 'l j F', $at->getTimestamp(), $zone ), $time );
	}

	/**
	 * What a bot sees: the same answer as a person, nothing saved.
	 *
	 * @param string $message Success message.
	 */
	private static function fake_success( string $message ): WP_REST_Response {
		return new WP_REST_Response(
			array(
				'ok'      => true,
				'message' => $message,
			),
			201
		);
	}

	/**
	 * A save failed: say so without leaking details.
	 */
	private static function save_failed(): WP_Error {
		return new WP_Error(
			'seaward_not_saved',
			__( 'Sorry, something went wrong on our side. Please call us instead.', 'seaward' ),
			array( 'status' => 500 )
		);
	}
}
