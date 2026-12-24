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

	const share = page.querySelector( '.rp-share' ), awake = page.querySelector( '.rp-awake' ), said = page.querySelector( '.rp-said' );
	const link = location.origin + location.pathname, say = ( t ) => { said.textContent = t; };
	if ( navigator.share || navigator.clipboard ) {
		share.hidden = false;
		share.addEventListener( 'click', async () => {
			try {
				if ( navigator.share ) await navigator.share( { title: document.querySelector( 'h1' ).textContent, url: link } );
				else { await navigator.clipboard.writeText( link ); say( 'Link copied.' ); }
			} catch ( e ) { if ( e.name !== 'AbortError' ) say( 'Copy the address at the top to share it.' ); }
		} );
	}
	// Phones go dark mid-recipe. The browser lets go of this when the page is hidden, so ask again on return.
	if ( 'wakeLock' in navigator ) {
		let lock = null, on = false;
		const ask = async () => { try { lock = await navigator.wakeLock.request( 'screen' ); return true; } catch { return false; } };
		awake.hidden = false;
		awake.addEventListener( 'click', async () => {
			on = ! on;
			if ( on && ! await ask() ) { on = false; say( 'This device will not keep the screen on.' ); } else say( '' );
			if ( ! on && lock ) { lock.release(); lock = null; }
			awake.setAttribute( 'aria-pressed', on );
			awake.textContent = on ? 'Screen stays on' : 'Keep screen on';
		} );
		document.addEventListener( 'visibilitychange', () => { if ( on && document.visibilityState === 'visible' ) ask(); } );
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
