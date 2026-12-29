/* Plays the demos in demos/. Each is a real page part that acts like a short video: it plays while it is on the
   screen, loops, and can be paused. People who turn motion off see each part finished, and can still step through. */
( () => {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	document.querySelectorAll( '.hsl-demo' ).forEach( ( box ) => {
		const screen = box.querySelector( '.hsl-demo-screen' ), stage = box.querySelector( '.hsl-demo-stage' ), steps = JSON.parse( box.dataset.steps ), fresh = screen.innerHTML;
		const tabs = [ ...box.querySelectorAll( '[data-go]' ) ], stop = box.querySelector( '[data-stop]' ), dot = document.createElement( 'i' );
		dot.className = 'd-dot';
		let run = 0, at = 0, held = false, seen = false, fast = false;
		const get = ( q ) => q[ 0 ] === '.' ? [ ...screen.querySelectorAll( q ) ] : [ screen.querySelector( `[data-d="${ q }"]` ) ].filter( Boolean );
		const playing = () => seen && ! held && ! document.hidden;

		/* Time only passes while it plays. A newer run ends an older one. */
		const wait = ( ms, me, tick ) => fast || ! ms ? Promise.resolve() : new Promise( ( ok, no ) => {
			let left = ms, was = performance.now();
			const go = ( now ) => {
				if ( me !== run ) {
					no( 'over' );
					return;
				}
				if ( playing() ) {
					left -= Math.min( 100, now - was );
				}
				was = now;
				tick?.( Math.min( 1, 1 - left / ms ) );
				left > 0 ? requestAnimationFrame( go ) : ok();
			};
			requestAnimationFrame( go );
		} );
		const point = ( el ) => {
			el = el.querySelector( '.d-ck, .d-plus, .d-add' ) || el;
			const a = el.getBoundingClientRect(), b = screen.getBoundingClientRect();
			dot.style.translate = `${ a.left - b.left + a.width / 2 }px ${ a.top - b.top + a.height / 2 }px`;
		};
		const DO = {
			wait: () => dot.classList.remove( 'on' ),
			on: ( l ) => l.forEach( ( e ) => e.classList.add( 'on' ) ),
			off: ( l ) => l.forEach( ( e ) => e.classList.remove( 'on' ) ),
			done: ( l ) => l.forEach( ( e ) => e.classList.add( 'done' ) ),
			text: ( l, v ) => l.forEach( ( e ) => ( e.textContent = v ) ),
			dish( [ e ], v ) { e.querySelector( '.d-dish' ).append( v ); e.classList.remove( 'is-open' ); e.classList.add( 'is-new' ); },
			fill: ( [ e ] ) => e.querySelectorAll( '.d-in' ).forEach( ( x, i ) => { x.style.setProperty( '--i', i ); x.classList.add( 'on' ); } ),
			async tap( [ e ], v, me ) {
				if ( fast ) {
					return;
				}
				dot.classList.add( 'on' );
				point( e );
				await wait( 620, me );
				dot.classList.add( 'hit' );
				await wait( 170, me );
				dot.classList.remove( 'hit' );
			},
			async type( [ e ], v, me ) {
				await wait( Math.min( 3600, 700 + v.length * 30 ), me, ( p ) => { e.textContent = v.slice( 0, Math.round( p * v.length ) ); e.scrollTop = 1e4; } );
				e.textContent = v;
			},
			async count( [ e ], v, me ) {
				const show = ( n ) => ( e.textContent = '$' + Math.round( n ).toLocaleString( 'en-US' ) );
				await wait( 900, me, ( p ) => show( v * ( 1 - ( 1 - p ) ** 3 ) ) );
				show( +v );
			},
		};
		async function part( k, me, bar ) {
			for ( const [ i, [ ms, what, to, v ] ] of steps[ k ].entries() ) {
				await DO[ what ]( to ? get( to ) : [], v, me );
				bar && bar.style.setProperty( '--p', ( i + 1 ) / steps[ k ].length );
				await wait( ms, me );
			}
		}
		async function play( from ) {
			const me = ++run;
			try {
				for ( let k = from; ; k = ( k + 1 ) % steps.length ) {
					if ( k === from || ! k ) { // Start clean, with everything before this part already done.
						fast = true;
						screen.classList.add( 'is-set' );
						screen.innerHTML = fresh;
						screen.append( dot );
						dot.classList.remove( 'on', 'hit' );
						for ( let j = 0; j < k; j++ ) {
							await part( j, me );
						}
						fast = calm.matches;
						screen.offsetWidth; // eslint-disable-line no-unused-expressions
						fast || screen.classList.remove( 'is-set' );
					}
					at = k;
					tabs.forEach( ( b, i ) => { i === k ? b.setAttribute( 'aria-current', 'step' ) : b.removeAttribute( 'aria-current' ); b.style.setProperty( '--p', 0 ); } );
					await part( k, me, tabs[ k ] );
					if ( calm.matches ) {
						return;
					}
				}
			} catch ( e ) {
				if ( e !== 'over' ) {
					throw e;
				}
			}
		}
		const hold = ( v ) => { held = v; box.classList.toggle( 'is-held', v ); stop?.setAttribute( 'aria-label', v ? 'Play the demo' : 'Pause the demo' ); };
		tabs.forEach( ( b, i ) => b.addEventListener( 'click', () => { hold( false ); play( i ); } ) );
		stop?.addEventListener( 'click', () => hold( ! held ) );
		if ( stop ) {
			stop.hidden = calm.matches;
		}
		calm.addEventListener( 'change', () => { if ( stop ) { stop.hidden = calm.matches; } play( at ); } );
		new IntersectionObserver( ( [ e ] ) => { const first = ! run; seen = e.isIntersecting; if ( seen && first ) { play( 0 ); } }, { threshold: .35 } ).observe( stage );
	} );
} )();
