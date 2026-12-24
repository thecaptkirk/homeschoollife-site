/* Bring in drafts: reads the files here and sends 10 recipes at a time. Two more
   files may come with them: costs.json, { "slug": { "total": 8.5 } }, and
   labels.json, { "slug": [ "No meat" ] }. */
( () => {
	const B = window.TMC_BRING, input = document.querySelector( '.hsl-bring input' ), say = document.querySelector( '#hsl-brought' );
	if ( ! B || ! input ) return;
	input.addEventListener( 'change', async () => {
		if ( ! input.files.length ) return;
		let list, added = 0, here = 0, bad = [];
		try {
			const all = await Promise.all( [ ...input.files ].map( async ( f ) => JSON.parse( await f.text() ) ) );
			const costs = all.find( ( x ) => ! Array.isArray( x ) && Object.values( x )[ 0 ]?.total ) || {};
			const labels = all.find( ( x ) => ! Array.isArray( x ) && Object.values( x ).every( Array.isArray ) ) || {};
			list = all.find( Array.isArray ).map( ( x ) => ( { ...x, cost: costs[ x.slug ]?.total || 0, labels: labels[ x.slug ] || [] } ) );
		} catch {
			list = null;
		}
		input.value = '';
		if ( ! Array.isArray( list ) || ! list.length ) {
			say.textContent = 'That file has no recipes in it.';
			return;
		}
		input.disabled = true;
		for ( let n = 0; n < list.length; n += 10 ) {
			say.textContent = `Bringing in ${ n + 1 } of ${ list.length }…`;
			const body = new URLSearchParams( { action: 'tmc_recipe_bring', nonce: B.nonce, recipes: JSON.stringify( list.slice( n, n + 10 ) ) } );
			const j = await fetch( B.ajax, { method: 'POST', credentials: 'same-origin', body } ).then( ( r ) => r.json() ).catch( () => null );
			if ( ! j?.success ) {
				say.textContent = `It stopped after ${ added } recipes. Try the same file again: it picks up where it left off.`;
				input.disabled = false;
				return;
			}
			added += j.data.new;
			here += j.data.here;
			bad = bad.concat( j.data.bad );
		}
		input.disabled = false;
		say.textContent = `${ added } brought in as drafts.` + ( here ? ` ${ here } were already here.` : '' ) + ( bad.length ? ` Could not read: ${ bad.join( ', ' ) }.` : '' ) + ' ';
		const a = document.createElement( 'a' );
		a.href = B.drafts;
		a.textContent = 'See the drafts';
		say.append( a );
	} );
} )();
