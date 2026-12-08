/**
 * seaward/bond-calculator front end, in the shared `seaward` store.
 *
 * Inputs live in the block context; every figure is a getter. figures() is the
 * same maths as $seaward_figures in render.php, and transfer duty uses
 * state.dutyBands, which PHP fills from Seaward_Transfer_Duty::BANDS.
 */
import { store, getContext } from '@wordpress/interactivity';

const rands = ( amount ) =>
	'R' +
	Math.round( amount )
		.toString()
		.replace( /\B(?=(\d{3})+(?!\d))/g, ' ' );

const duty = ( price ) => {
	let result = 0;
	for ( const [ from, base, rate ] of state.dutyBands ) {
		if ( price > from ) {
			result = base + ( price - from ) * rate;
		}
	}
	return Math.round( result );
};

const figures = ( c ) => {
	const r = c.rate / 1200;
	const n = c.years * 12;

	const deposit = ( c.price * c.deposit ) / 100;
	const loan = c.price - deposit;
	const monthly = loan > 0 ? ( loan * r ) / ( 1 - Math.pow( 1 + r, -n ) ) : 0;
	const total = monthly * n;
	const share = total > 0 ? Math.round( ( loan / total ) * 100 ) : 100;

	const pay = c.income * state.affordRate;
	const maxLoan = ( pay * ( 1 - Math.pow( 1 + r, -n ) ) ) / r;
	const maxPrice = Math.round( ( maxLoan + c.cash ) / 10000 ) * 10000;

	return {
		deposit,
		loan,
		monthly,
		total,
		interest: Math.max( total - loan, 0 ),
		duty: duty( c.price ),
		share,
		pay,
		maxLoan,
		maxPrice,
	};
};

const f = () => figures( getContext() );

const { state } = store( 'seaward', {
	state: {
		get isPay() {
			return getContext().mode === 'pay';
		},
		get isAfford() {
			return getContext().mode === 'afford';
		},
		get isMode() {
			const ctx = getContext();
			return ctx.m === ctx.mode;
		},
		get isTerm() {
			const ctx = getContext();
			return ctx.term === ctx.years;
		},

		get priceText() {
			return rands( getContext().price );
		},
		get depositText() {
			return getContext().deposit + '% · ' + rands( f().deposit );
		},
		get rateText() {
			return Number( getContext().rate ).toFixed( 2 ) + '%';
		},
		get monthlyText() {
			return rands( f().monthly );
		},
		get loanText() {
			return rands( f().loan );
		},
		get interestText() {
			return rands( f().interest );
		},
		get totalText() {
			return rands( f().total );
		},
		get depositAmount() {
			return rands( f().deposit );
		},
		get dutyText() {
			return rands( f().duty );
		},
		get upfrontText() {
			const { deposit, duty: d } = f();
			return rands( deposit + d );
		},
		get principalW() {
			return f().share + '%';
		},
		get interestW() {
			return 100 - f().share + '%';
		},

		get incomeText() {
			return rands( getContext().income );
		},
		get cashText() {
			return rands( getContext().cash );
		},
		get payText() {
			return rands( f().pay );
		},
		get maxLoanText() {
			return rands( f().maxLoan );
		},
		get maxPriceText() {
			return rands( f().maxPrice );
		},
		get maxDutyText() {
			return rands( duty( f().maxPrice ) );
		},
		get budgetUrl() {
			const url = new URL( state.propertiesUrl, window.location.href );
			url.searchParams.set( 'max_price', f().maxPrice );
			return url.toString();
		},
	},
	actions: {
		setCalcField( event ) {
			getContext()[ event.target.name ] = Number( event.target.value );
		},
		pickCalcMode() {
			const ctx = getContext();
			ctx.mode = ctx.m;
		},
		pickTerm() {
			const ctx = getContext();
			ctx.years = ctx.term;
		},

		// Set the shared budget; the listings add "Within your budget" badges.
		// With listings on this page, stay here and scroll to them; otherwise
		// the link opens the properties archive with ?max_price=.
		applyBudget( event ) {
			const listings = document.getElementById( 'listings' );
			if ( ! listings || ! Array.isArray( state.areas ) ) {
				return;
			}
			event.preventDefault();
			state.budget = f().maxPrice;
			state.areas = [];
			if ( state.type === 'commercial' ) {
				state.type = ''; // Budgets are for homes; show every home type.
			}
			const reduce = window.matchMedia(
				'(prefers-reduced-motion: reduce)'
			).matches;
			listings.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth' } );
		},
	},
} );
