/* Comments under a guide: send without leaving the page, so nothing typed is lost. Without this file, the form still works. */
( () => {
	const form = document.querySelector( '.hsl-talk form' );
	if ( ! form ) {
		return;
	}
	const err = form.querySelector( '.hsl-talk-err' ), b = form.querySelector( 'button' ), calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	form.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();
		err.textContent = '';
		b.disabled = true;
		const d = new FormData( form );
		d.set( 'hsl_talk', 'json' );
		let r = { say: 'That didn’t send. Check your signal, then try again.' };
		try {
			r = await ( await fetch( location.pathname, { method: 'POST', body: d } ) ).json();
		} catch ( x ) { /* It says so below. */ }
		b.disabled = false;
		if ( ! r.ok ) {
			err.textContent = r.say;
			return;
		}
		const tall = form.offsetHeight, note = document.createElement( 'p' );
		note.className = 'hsl-talk-thanks';
		note.tabIndex = -1;
		note.setAttribute( 'role', 'status' );
		note.innerHTML = '<b>Thank you.</b> We read each comment before it shows here.';
		form.replaceWith( note );
		note.focus( { preventScroll: true } );
		if ( ! calm ) {
			note.animate( [ { height: tall + 'px', opacity: 0 }, { height: note.offsetHeight + 'px', opacity: 1 } ], { duration: 400, easing: 'cubic-bezier(.2,.7,.2,1)' } );
		}
	} );
} )();
