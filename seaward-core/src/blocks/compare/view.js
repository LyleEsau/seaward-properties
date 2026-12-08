/**
 * seaward/compare front end, in the shared `seaward` store.
 *
 * The server formatted every value (state.compare.homes[id].values[row]), so
 * these getters only look things up. Context: { ids: [ this, a, b ] } on the
 * table, { row } on rows, { col } on cells and column headers. The same
 * getters exist as closures in render.php for the first paint.
 */
import { store, getContext } from '@wordpress/interactivity';

const homeAt = () => {
	const { ids, col } = getContext();
	return state.compare.homes[ ids[ col ] ] || null;
};

const { state } = store( 'seaward', {
	state: {
		get compareText() {
			return homeAt()?.values[ getContext().row ]?.text ?? '';
		},
		get compareTitle() {
			return homeAt()?.title ?? '';
		},
		get compareUrl() {
			return homeAt()?.url ?? '';
		},
		get isCompareEmpty() {
			return ! homeAt();
		},
		// The best value in this row, among the homes shown. Only marked when
		// the homes differ, so three equal values have no "winner".
		get isCompareBest() {
			const { ids, row } = getContext();
			const mine = homeAt()?.values[ row ]?.v ?? null;
			const all = ids
				.map( ( id ) => state.compare.homes[ id ]?.values[ row ]?.v )
				.filter( ( v ) => v !== null && v !== undefined );
			if ( mine === null || new Set( all ).size < 2 ) {
				return false;
			}
			const best =
				state.compare.better[ row ] === 'low'
					? Math.min( ...all )
					: Math.max( ...all );
			return mine === best;
		},
	},
	actions: {
		pickCompare( event ) {
			const ctx = getContext();
			ctx.ids[ ctx.col ] = Number( event.target.value );
		},
	},
} );
