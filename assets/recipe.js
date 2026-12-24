/* The recipe page: hide the kid jobs, and mark skills as practiced. Both are
   remembered on this device only. Amounts and Print are in site.js. */
( () => {
	const page = document.querySelector( '.hsl-rp' );
	if ( ! page ) return;
	const get = ( k ) => { try { return JSON.parse( localStorage.getItem( k ) ); } catch { return null; } };
	const set = ( k, v ) => { try { localStorage.setItem( k, JSON.stringify( v ) ); } catch { /* Private windows. */ } };

	const label = page.querySelector( '.rp-switch' ), fold = page.querySelector( '.rp-fold' );
	if ( label ) {
		const box = label.querySelector( 'input' );
		const show = () => {
			fold.classList.toggle( 'is-shut', ! box.checked );
			fold.inert = ! box.checked;
		};
		label.hidden = false;
		box.checked = get( 'hslKidJobs' ) !== false;
		fold.classList.add( 'is-still' );
		show();
		requestAnimationFrame( () => requestAnimationFrame( () => fold.classList.remove( 'is-still' ) ) );
		box.addEventListener( 'change', () => {
			show();
			set( 'hslKidJobs', box.checked );
		} );
	}

	const done = new Set( get( 'hslSkills' ) || [] );
	page.querySelectorAll( '[data-skill]' ).forEach( ( b ) => {
		const id = +b.dataset.skill;
		b.setAttribute( 'aria-pressed', done.has( id ) );
		b.addEventListener( 'click', () => {
			done[ done.has( id ) ? 'delete' : 'add' ]( id );
			b.setAttribute( 'aria-pressed', done.has( id ) );
			set( 'hslSkills', [ ...done ] );
		} );
	} );
} )();
