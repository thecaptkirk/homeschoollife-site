/* Finding recipes: the list changes as you type or pick. Without this, the Find button does it. */
( () => {
	const form = document.querySelector( '.hsl-finder' ), box = document.querySelector( '.hsl-found' );
	if ( ! form || ! box ) return;
	form.classList.add( 'is-live' );
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	let wait, turn = 0;
	const ask = () => { const d = new FormData( form ); [ ...d ].forEach( ( [ k, v ] ) => v.trim() || d.delete( k ) ); const q = new URLSearchParams( d ).toString(); return form.action + ( q ? '?' + q : '' ); };
	const load = async ( url, keep ) => {
		const mine = ++turn;
		box.classList.add( 'is-busy' );
		try {
			const r = await fetch( url );
			if ( ! r.ok && r.status !== 404 ) throw 0;
			const d = new DOMParser().parseFromString( await r.text(), 'text/html' ), next = d.querySelector( '.hsl-found' ), f = d.querySelector( '.hsl-finder' );
			if ( mine !== turn ) return;
			if ( ! next || ! f ) throw 0;
			box.innerHTML = next.innerHTML;
			[ '.hsl-groups', '.hsl-count' ].forEach( ( s ) => { form.querySelector( s ).innerHTML = f.querySelector( s ).innerHTML; } );
			if ( ! calm.matches ) box.animate( [ { opacity: 0, transform: 'translateY(-8px)' }, { opacity: 1, transform: 'none' } ], { duration: 400, easing: 'cubic-bezier(.3,.7,.3,1)' } );
			if ( ! keep ) history.replaceState( null, '', url );
		} catch { if ( mine === turn ) location.href = url; }
		if ( mine === turn ) box.classList.remove( 'is-busy' );
	};
	form.addEventListener( 'submit', ( e ) => { e.preventDefault(); clearTimeout( wait ); load( ask() ); } );
	form.addEventListener( 'change', ( e ) => { if ( e.target.tagName === 'SELECT' || e.target.type === 'checkbox' ) { const p = form.querySelector( '.hsl-no p' ); if ( p ) p.hidden = ! form.querySelector( '.hsl-no :checked' ); load( ask() ); } } );
	form.addEventListener( 'input', ( e ) => { if ( e.target.type === 'search' ) { clearTimeout( wait ); wait = setTimeout( () => load( ask() ), 350 ); } } );
} )();
