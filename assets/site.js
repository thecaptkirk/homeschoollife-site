/* Homeschool Life: draws the roof over the hero photo, and turns the sample
   days into tabs. Without JavaScript the photo and every day still show. */
( () => {
	// The account menu. It works without this too. This picks the right links, and closes it when someone is done.
	document.querySelectorAll( '.hsl-acct' ).forEach( ( box ) => {
		const menu = box.querySelector( '.hsl-acct-menu' ), top = box.querySelector( 'summary' ), calm = matchMedia( '(prefers-reduced-motion: reduce)' );
		const who = () => {
			let on = false;
			try { on = localStorage.getItem( 'hslfIn' ) === '1'; } catch ( e ) { /* Private windows. */ }
			box.classList.toggle( 'is-in', on );
		};
		const move = ( out ) => menu.animate( [ { opacity: 0, transform: 'translateY(-10px)' }, { opacity: 1, transform: 'none' } ], { duration: calm.matches ? 0 : out ? 220 : 400, easing: 'cubic-bezier(.3,.7,.3,1)', direction: out ? 'reverse' : 'normal' } );
		let going = false;
		const shut = () => {
			if ( ! box.open || going ) return;
			going = true;
			box.classList.add( 'is-going' );
			move( true ).onfinish = () => { box.open = going = false; box.classList.remove( 'is-going' ); };
		};
		who();
		addEventListener( 'pageshow', () => { who(); box.open = false; } );
		top.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			if ( box.open ) return shut();
			who();
			box.open = true;
			move();
		} );
		document.addEventListener( 'click', ( e ) => { if ( ! box.contains( e.target ) ) shut(); } );
		document.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' && box.open ) { shut(); top.focus(); } } );
		box.addEventListener( 'focusout', ( e ) => { if ( e.relatedTarget && ! box.contains( e.relatedTarget ) ) shut(); } );
	} );

	document.querySelectorAll( '.hsl-house' ).forEach( ( el ) => {
		const d = 'M-14 232 L300 -10 L614 232';
		el.insertAdjacentHTML( 'beforeend', `<svg class="hsl-roof" viewBox="-40 -50 680 660" aria-hidden="true"><path class="band" pathLength="1" d="${ d }"/><path class="line" pathLength="1" d="${ d }"/></svg>` );
	} );

	// Recipes: the plus and minus rework every amount on the page.
	document.querySelectorAll( '.hsl-recipe' ).forEach( ( recipe ) => {
		const control = recipe.querySelector( '.hsl-serves' );
		if ( ! control ) return;
		const base = +control.dataset.base, step = +control.dataset.step, out = control.querySelector( 'output' );
		const least = base % step || step, most = Math.max( base * 6, 24 );
		const [ less, more ] = control.querySelectorAll( 'button' );
		const FR = [ [ 0, '' ], [ 1 / 8, '⅛' ], [ 1 / 4, '¼' ], [ 1 / 3, '⅓' ], [ 3 / 8, '⅜' ], [ 1 / 2, '½' ], [ 5 / 8, '⅝' ], [ 2 / 3, '⅔' ], [ 3 / 4, '¾' ], [ 7 / 8, '⅞' ], [ 1, '' ] ];
		const near = ( q ) => {
			const f = q - Math.floor( q + 1e-6 );
			return FR.reduce( ( a, b ) => ( Math.abs( b[ 0 ] - f ) < Math.abs( a[ 0 ] - f ) ? b : a ) );
		};
		const say = ( q ) => {
			const [ f, mark ] = near( q ), whole = Math.floor( q + 1e-6 ) + ( f === 1 ? 1 : 0 );
			return ( whole || '' ) + mark || '⅛';
		};
		// Amounts people can measure: ⅝ cup is ½ cup + 2 tablespoons.
		const SPOONS = { teaspoon: 1, tsp: 1, tablespoon: 3, tbsp: 3, cup: 48 };
		const word = ( q, one, short ) => say( q ) + ' ' + ( short ? { teaspoon: 'tsp', tablespoon: 'tbsp' }[ one ] || one : one ) + ( q > 1.01 && ! ( short && one !== 'cup' ) ? 's' : '' );
		const measure = ( tsp, unit ) => {
			const short = unit === 'tsp' || unit === 'tbsp', parts = [];
			const cups = tsp / 48, whole = Math.floor( cups + .003 );
			const part = [ 0, 1 / 4, 1 / 3, 1 / 2, 2 / 3, 3 / 4 ].filter( ( f ) => whole + f <= cups + .003 ).pop();
			if ( unit === 'cup' ? cups >= .247 : cups >= .747 || ( part && Math.abs( whole + part - cups ) < .003 ) ) {
				parts.push( word( whole + part, 'cup', short ) );
				tsp -= ( whole + part ) * 48;
			}
			if ( ! parts.length && tsp >= 2.87 && tsp < 3 ) tsp = 3;
			if ( tsp >= 2.99 ) {
				const half = Math.round( tsp / 1.5 ) / 2;
				const spoons = parts.length || Math.abs( half * 3 - tsp ) < .1 ? half : Math.floor( tsp / 3 + .003 );
				parts.push( word( spoons, 'tablespoon', short ) );
				tsp = parts.length > 1 ? 0 : tsp - spoons * 3;
			}
			const size = tsp < 1 ? 8 : 4;
			tsp = Math.round( tsp * size ) / size;
			if ( tsp > 0 || ! parts.length ) parts.push( word( tsp || 1 / 8, 'teaspoon', short ) );
			return parts.join( ' + ' );
		};
		const lines = [ ...recipe.querySelectorAll( '.hsl-check li[data-q]' ) ].map( ( li ) => ( { li, b: li.querySelector( 'b' ), name: li.querySelector( 'b + span' ), was: [ li.querySelector( 'b' ).textContent, li.querySelector( 'b + span' ).textContent ], ...li.dataset } ) );
		let now = base;
		const draw = () => {
			const by = now / base;
			out.textContent = now;
			less.disabled = now <= least;
			more.disabled = now >= most;
			recipe.querySelectorAll( '.hsl-makes' ).forEach( ( m ) => { m.textContent = Math.max( 1, Math.round( m.dataset.base * by ) ); } );
			lines.forEach( ( l ) => {
				let amount = l.was[ 0 ], name = l.was[ 1 ];
				if ( now !== base ) {
					const q = l.q * by, top = l.q2 ? l.q2 * by : q;
					amount = SPOONS[ l.unit ] && ! l.q2 && ! l.note ? measure( q * SPOONS[ l.unit ], l.unit )
						: say( q ) + ( l.q2 ? ' to ' + say( top ) : '' ) + ( l.note ? ' ' + l.note : '' ) + ( l.unit ? ' ' + ( top > 1.01 ? l.units : l.unit ) : '' );
					if ( l.one ) name = top > 1.01 ? l.many : l.one;
				}
				if ( l.b.textContent !== amount ) {
					l.b.textContent = amount;
					l.li.classList.remove( 'is-new' );
					l.li.offsetWidth;
					l.li.classList.add( 'is-new' );
				}
				l.name.textContent = name;
			} );
		};
		[ less, more ].forEach( ( b ) => {
			b.hidden = false;
			b.addEventListener( 'click', () => {
				now = Math.min( most, Math.max( least, now + step * b.dataset.by ) );
				draw();
			} );
		} );
		control.querySelector( '.hsl-stepper' ).classList.add( 'is-on' );
		draw();
	} );

	document.querySelectorAll( '.hsl-print-btn:not(.rp-share, .rp-awake)' ).forEach( ( b ) => b.addEventListener( 'click', () => window.print() ) );

	document.querySelectorAll( '.hsl-day-set' ).forEach( ( set, n ) => {
		const days = [ ...set.querySelectorAll( ':scope > .hsl-day' ) ];
		if ( days.length < 2 ) return;
		const tabs = document.createElement( 'div' );
		tabs.className = 'hsl-tabs';
		tabs.setAttribute( 'role', 'tablist' );
		tabs.setAttribute( 'aria-label', 'Choose an age' );
		const stage = document.createElement( 'div' );
		stage.className = 'hsl-stage';
		set.prepend( tabs, stage );
		let open = false; // The first age opens at full size at once, so a link to a lower section lands right.
		const show = ( i, focus ) => {
			const from = stage.offsetHeight;
			days.forEach( ( day, k ) => {
				day.hidden = k !== i;
				tabs.children[ k ].setAttribute( 'aria-selected', k === i );
				tabs.children[ k ].tabIndex = k === i ? 0 : -1;
			} );
			if ( focus ) tabs.children[ i ].focus();
			stage.style.height = '';
			const to = stage.offsetHeight;
			if ( open && from !== to ) {
				stage.style.height = from + 'px';
				stage.offsetHeight;
				stage.style.height = to + 'px';
				setTimeout( () => { stage.style.height = ''; }, 450 );
			}
		};
		days.forEach( ( day, i ) => {
			const tab = document.createElement( 'button' );
			tab.type = 'button';
			tab.className = 'hsl-tab';
			tab.id = `hsl-tab-${ n }-${ i }`;
			tab.textContent = day.querySelector( 'h3' ).textContent;
			tab.setAttribute( 'role', 'tab' );
			day.id = day.id || `hsl-day-${ n }-${ i }`;
			tab.setAttribute( 'aria-controls', day.id );
			day.setAttribute( 'role', 'tabpanel' );
			day.setAttribute( 'aria-labelledby', tab.id );
			tab.addEventListener( 'click', () => show( i ) );
			tab.addEventListener( 'keydown', ( e ) => {
				const step = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( step ) show( ( i + step + days.length ) % days.length, true );
			} );
			tabs.append( tab );
			stage.append( day );
		} );
		// A link can open one age: /life-skills/#teens.
		const asked = () => {
			const i = days.findIndex( ( d ) => '#' + d.id === location.hash );
			if ( i >= 0 ) { show( i ); set.scrollIntoView( { block: 'center' } ); }
			return i >= 0;
		};
		if ( ! asked() ) show( 0 );
		open = true;
		addEventListener( 'hashchange', asked );
	} );
} )();
