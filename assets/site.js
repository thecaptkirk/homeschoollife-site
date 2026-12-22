/* Homeschool Life: draws the roof over the hero photo, and turns the sample
   days into tabs. Without JavaScript the photo and every day still show. */
( () => {
	document.querySelectorAll( '.hsl-house' ).forEach( ( el ) => {
		const d = 'M-14 232 L300 -10 L614 232';
		el.insertAdjacentHTML( 'beforeend', `<svg class="hsl-roof" viewBox="-40 -50 680 660" aria-hidden="true"><path class="band" pathLength="1" d="${ d }"/><path class="line" pathLength="1" d="${ d }"/></svg>` );
	} );

	document.querySelectorAll( '.hsl-print-btn' ).forEach( ( b ) => b.addEventListener( 'click', () => window.print() ) );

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
			if ( from && from !== to ) {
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
			tab.setAttribute( 'aria-controls', `hsl-day-${ n }-${ i }` );
			day.id = `hsl-day-${ n }-${ i }`;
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
		show( 0 );
	} );
} )();
