/* Plays the demos in demos/. Each is a real page part that acts like a short video: it plays while it is on the
   screen, loops, and can be paused. People who turn motion off see each part finished, and can still step through. */
( () => {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	document.querySelectorAll( '.hsl-demo' ).forEach( ( box ) => {
		const screen = box.querySelector( '.hsl-demo-screen' ), stage = box.querySelector( '.hsl-demo-stage' ), steps = JSON.parse( box.dataset.steps ), fresh = screen.innerHTML;
		const tabs = [ ...box.querySelectorAll( '[data-go]' ) ], stop = box.querySelector( '[data-stop]' ), dot = document.createElement( 'i' );
		dot.className = 'd-dot';
		let run = 0, at = 0, held = false, seen = false, fast = false;
		const pop = document.createElement( 'div' );
		pop.className = 'd-toast';
		pop.setAttribute( 'aria-hidden', 'true' );
		box.querySelector( '.hsl-demo-in' ).append( pop );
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
		const at_ = ( el ) => {
			const a = el.getBoundingClientRect(), b = screen.getBoundingClientRect();
			return { x: a.left - b.left + a.width / 2, y: a.top - b.top + a.height / 2, w: a.width, h: a.height };
		};
		/* The finger. It heads for the middle of its target the whole way, so it lands there even if the target moves. */
		let rest = 0, spot = null;
		const aim = ( el ) => at_( el.querySelector( '.d-ck, .d-plus, .d-add' ) || el );
		const move = ( x, y ) => { spot = { x, y }; dot.style.translate = `${ x }px ${ y }px`; };
		const hide = () => { clearTimeout( rest ); dot.classList.remove( 'on', 'hit' ); };
		const glide = ( p ) => ( p < .5 ? 4 * p ** 3 : 1 - ( 2 - 2 * p ) ** 3 / 2 );
		const DO = {
			wait: hide,
			on: ( l ) => l.forEach( ( e ) => e.classList.add( 'on' ) ),
			off: ( l ) => l.forEach( ( e ) => e.classList.remove( 'on' ) ),
			done: ( l ) => l.forEach( ( e ) => e.classList.add( 'done' ) ),
			text: ( l, v ) => l.forEach( ( e ) => ( e.textContent = v ) ),
			add: ( l, v ) => l.forEach( ( e ) => e.classList.add( v ) ),
			cut: ( l, v ) => l.forEach( ( e ) => e.classList.remove( v ) ),
			css: ( l, v ) => l.forEach( ( e ) => e.style.setProperty( ...v.split( ':' ) ) ),
			/* The section being used glides to the middle, and the other one steps back. With nothing named, both go home.
			   Phones show one section at a time already. */
			async cam( [ e ], v, me ) {
				const all = [ ...screen.querySelectorAll( '.d-cols > *, .d-two > *' ) ], was = all.find( ( x ) => x.classList.contains( 'is-mid' ) ), now = e && stage.clientWidth > 560 ? all.find( ( x ) => x.contains( e ) ) : undefined;
				if ( fast || was === now ) {
					return;
				}
				hide();
				all.forEach( ( x ) => {
					x.classList.toggle( 'is-mid', x === now );
					x.classList.toggle( 'is-back', !! now && x !== now );
					x.style.translate = x === now ? `${ screen.offsetWidth / 2 - x.offsetLeft - x.offsetWidth / 2 }px 0` : '';
				} );
				await wait( 680, me );
			},
			/* A copy of one thing flies to another, in a curve. */
			async fly( [ e ], v, me ) {
				const to = get( v )[ 0 ];
				if ( fast || ! e || ! to ) {
					return;
				}
				const pick = ( x ) => x.querySelector( 'img, .d-star' ) || x, src = pick( e ), a = at_( src ), b = at_( pick( to ) ), c = src.cloneNode( true );
				c.removeAttribute( 'data-d' );
				c.classList.add( 'd-fly' );
				c.style.width = a.w + 'px';
				c.style.height = a.h + 'px';
				screen.append( c );
				const z = Math.min( 1.4, Math.max( .3, Math.min( b.w / a.w, b.h / a.h ) ) );
				try {
					await wait( 760, me, ( p ) => {
						const k = glide( Math.max( 0, p ) );
						c.style.transform = `translate(${ a.x - a.w / 2 + ( b.x - a.x ) * k }px, ${ a.y - a.h / 2 + ( b.y - a.y ) * k - Math.sin( Math.PI * k ) * 60 }px) scale(${ 1 + ( z - 1 ) * k + Math.sin( Math.PI * k ) * .25 }) rotate(${ Math.sin( Math.PI * k ) * -5 }deg)`;
					} );
				} finally {
					c.remove();
				}
			},
			/* A little burst of stars. */
			burst( [ e ] ) {
				if ( fast || ! e ) {
					return;
				}
				const p = at_( e );
				for ( let i = 0; i < 16; i++ ) {
					const s = document.createElement( 'i' ), a = i / 16 * 2 * Math.PI + Math.random() * .3, d = 60 + Math.random() * 90;
					s.className = 'd-bit';
					s.style.cssText = `left:${ p.x }px;top:${ p.y }px;--x:${ Math.cos( a ) * d }px;--y:${ Math.sin( a ) * d }px;--c:${ [ '#f2b134', '#1f7683', '#b4492f', '#12415f' ][ i % 4 ] }`;
					s.addEventListener( 'animationend', () => s.remove() );
					screen.append( s );
				}
			},
			/* A phone reminder drops in over the edge. No words puts it away. */
			toast( l, v ) {
				pop.classList.toggle( 'on', !! v && ! fast );
				if ( v ) {
					pop.innerHTML = '<i></i><span><b></b><small></small></span>';
					pop.querySelector( 'b' ).textContent = v[ 0 ];
					pop.querySelector( 'small' ).textContent = v[ 1 ];
				}
			},
			dish( [ e ], v ) { e.querySelector( '.d-dish' ).append( v ); e.classList.remove( 'is-open' ); e.classList.add( 'is-new' ); },
			/* Everything waiting inside lands in place, one by one. Say where from, and it flies in from there. */
			fill( [ e ], v ) {
				const l = [ ...e.querySelectorAll( '.d-in:not(.on)' ) ].filter( ( x ) => x.checkVisibility() ), from = v && ! fast && at_( get( v )[ 0 ] );
				from && l.map( ( x ) => [ x, at_( x ) ] ).forEach( ( [ x, p ] ) => { x.style.transition = 'none'; x.style.setProperty( '--from', `translate(${ from.x - p.x }px, ${ from.y - p.y }px) scale(.35)` ); } );
				from && screen.offsetWidth;
				e.querySelectorAll( '.d-in:not(.on)' ).forEach( ( x ) => { x.style.transition = ''; x.style.setProperty( '--i', Math.max( 0, l.indexOf( x ) ) ); x.classList.add( 'on' ); } );
			},
			async tap( [ e ], v, me ) {
				if ( fast ) {
					return;
				}
				const mid = screen.querySelector( '.is-mid' );
				if ( mid && ! mid.contains( e ) ) {
					await DO.cam( [], 0, me );
				}
				clearTimeout( rest );
				const end = aim( e );
				if ( ! dot.classList.contains( 'on' ) ) { // It comes in from just below, like a hand does.
					const far = Math.min( 110, screen.offsetWidth * .16 );
					move( end.x + far * .55, end.y + far );
				}
				const from = spot, way = Math.hypot( end.x - from.x, end.y - from.y );
				dot.classList.add( 'on' );
				await wait( Math.min( 780, 340 + way * .9 ), me, ( p ) => {
					const k = p < .5 ? 2 * p * p : 1 - ( 2 - 2 * p ) ** 2 / 2, to = aim( e );
					move( from.x + ( to.x - from.x ) * k, from.y + ( to.y - from.y ) * k );
				} );
				e.classList.add( 'd-hov' );
				await wait( 130, me );
				dot.classList.add( 'hit' );
				await wait( 150, me );
				dot.classList.remove( 'hit' );
				await wait( 90, me );
				e.classList.remove( 'd-hov' );
				rest = setTimeout( hide, 380 ); // Nothing else to tap? It fades where it is.
			},
			async type( [ e ], v, me ) {
				hide();
				await wait( Math.min( 3600, 700 + v.length * 30 ), me, ( p ) => { e.textContent = v.slice( 0, Math.round( p * v.length ) ); e.scrollTop = 1e4; } );
				e.textContent = v;
			},
			async count( [ e ], v, me ) {
				const was = parseFloat( e.textContent.replace( /[^0-9.]/g, '' ) ) || 0, sign = e.textContent.trim()[ 0 ] === '$' ? '$' : '', places = String( v ).split( '.' )[ 1 ]?.length || 0;
				const show = ( n ) => ( e.textContent = sign + n.toLocaleString( 'en-US', { minimumFractionDigits: places, maximumFractionDigits: places } ) );
				await wait( 700, me, ( p ) => show( was + ( v - was ) * ( 1 - ( 1 - p ) ** 3 ) ) );
				show( +v );
			},
		};
		async function part( k, me, bar ) {
			DO.toast( [] );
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
						hide();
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
		new IntersectionObserver( ( [ e ] ) => { const first = ! run; seen = e.isIntersecting; if ( seen ) { box.classList.add( 'is-in' ); } if ( seen && first ) { play( 0 ); } }, { threshold: .35 } ).observe( stage );
	} );
} )();
