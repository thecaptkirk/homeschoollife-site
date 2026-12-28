/* Family Planner page: the photo holds still while each spotlight fades in, has its moment, and fades out.
   It works with however many spotlights the page has. Without this file, or for people who
   turn motion off, or on a very short screen, they are ordinary sections one after another. */
( () => {
	const show = document.querySelector( '.hsl-show' ), spots = show ? [ ...show.querySelectorAll( ':scope > .hsl-spot' ) ] : [];
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ), fits = matchMedia( '(min-height: 540px)' );
	if ( spots.length > 1 && window.CSS?.supports( 'height', '1svh' ) ) {
		const hold = document.createElement( 'div' ), bg = document.createElement( 'div' ), nav = document.createElement( 'nav' );
		hold.className = 'hsl-show-hold';
		bg.className = 'hsl-show-bg';
		nav.className = 'hsl-show-nav';
		nav.setAttribute( 'aria-label', 'Parts of the planner' );
		const photo = ( s ) => [ ...s.classList ].find( ( c ) => c.startsWith( 'is-style-hsl-' ) ) || 'is-style-hsl-lake';
		const layers = {}; // One for each photo. Neighbors with the same photo share it, so only the words and picture change.
		const layer = ( s ) => layers[ photo( s ) ] ||= bg.appendChild( document.createElement( 'i' ) );
		const buttons = spots.map( ( s, i ) => {
			const b = document.createElement( 'button' );
			b.type = 'button';
			b.textContent = ( s.id || `Part ${ i + 1 }` ).replace( /-/g, ' ' ).replace( /^./, ( c ) => c.toUpperCase() );
			b.addEventListener( 'click', () => to( i ) );
			return nav.appendChild( b );
		} );
		let on = false, now = -1, tick = 0;
		const step = () => ( show.offsetHeight - hold.offsetHeight ) / ( spots.length - 1 );
		const to = ( i, behavior = 'smooth' ) => scrollTo( { top: show.getBoundingClientRect().top + scrollY + i * step(), behavior } );
		const see = () => {
			tick = 0;
			const top = -show.getBoundingClientRect().top;
			const i = Math.max( 0, Math.min( spots.length - 1, Math.round( top / step() ) ) );
			const near = top > -innerHeight * .55 && top < show.offsetHeight; // The first one waits until it is mostly on the screen.
			if ( near ) {
				spots.slice( Math.max( 0, i - 1 ), i + 2 ).forEach( ( s ) => { // Get the next photo and picture ready.
					layer( s ).classList.add( photo( s ) );
					s.querySelectorAll( 'img' ).forEach( ( im ) => ( im.loading = 'eager' ) );
				} );
			}
			if ( ! near || i === now ) {
				return;
			}
			now = i;
			Object.values( layers ).forEach( ( l ) => l.classList.toggle( 'is-now', l === layer( spots[ i ] ) ) );
			spots.forEach( ( s, k ) => { s.classList.toggle( 'is-now', k === i ); s.classList.toggle( 'is-past', k < i ); } );
			buttons.forEach( ( b, k ) => k === i ? b.setAttribute( 'aria-current', 'true' ) : b.removeAttribute( 'aria-current' ) );
			nav.scrollTo( { left: buttons[ i ].offsetLeft - ( nav.clientWidth - buttons[ i ].offsetWidth ) / 2, behavior: 'smooth' } );
		};
		const later = () => { tick = tick || requestAnimationFrame( see ); };
		const turn = () => { now = -1; later(); }; // A turned phone needs its buttons lined up again.
		const set = () => {
			const want = ! calm.matches && fits.matches;
			if ( want === on ) {
				return;
			}
			on = want;
			show.classList.toggle( 'is-on', on );
			if ( on ) {
				show.style.setProperty( '--n', spots.length );
				hold.append( bg, ...spots, nav );
				show.append( hold );
				now = -1;
				addEventListener( 'scroll', later, { passive: true } );
				addEventListener( 'resize', turn );
				layer( spots[ 0 ] ).classList.add( photo( spots[ 0 ] ), 'is-now' );
				see();
			} else {
				removeEventListener( 'scroll', later );
				removeEventListener( 'resize', turn );
				show.append( ...spots );
				hold.remove();
			}
		};
		const link = () => { const i = spots.findIndex( ( s ) => s.id && '#' + s.id === location.hash ); if ( on && i >= 0 ) { to( i, 'instant' ); } };
		set();
		calm.addEventListener( 'change', set );
		fits.addEventListener( 'change', set );
		addEventListener( 'hashchange', link );
		link();
	}

	// The cards after it rise in as they come up.
	if ( ! calm.matches && 'IntersectionObserver' in window ) {
		const seen = new IntersectionObserver( ( l ) => l.forEach( ( e ) => { if ( e.isIntersecting ) { e.target.classList.add( 'is-up' ); seen.unobserve( e.target ); setTimeout( () => e.target.classList.remove( 'can-rise', 'is-up' ), 1200 ); } } ), { rootMargin: '0px 0px -8%' } );
		document.querySelectorAll( '.hsl-plan-more > h2, .hsl-plan-more .hsl-card, .hsl-tips li, .hsl-tile, .hsl-ages .hsl-day-set, .hsl-lesson-card, .hsl-tonight-copy, .hsl-home-plan > *, .hsl-list-body .wp-block-post, .hsl-four .wp-block-post, .hsl-more .wp-block-post, .hsl-print, .hsl-join > *, .hsl-idea > *' ).forEach( ( el ) => {
			if ( el.getBoundingClientRect().top < innerHeight * .9 ) return; // Already on the screen: leave it.
			el.classList.add( 'can-rise' );
			el.style.setProperty( '--wait', ( el.matches( '.hsl-card, li, .hsl-tile, .hsl-print' ) ? [ ...el.parentNode.children ].indexOf( el ) % 4 * 80 : 0 ) + 'ms' );
			seen.observe( el );
		} );
	}
} )();
