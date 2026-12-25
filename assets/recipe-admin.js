/* The recipe form in the dashboard. Everything on screen is drawn from `f`, and
   saving sends `f` back, where every part is checked again. */
( () => {
	const T = window.TMC_RECIPE, root = document.querySelector( '#hsl-recipe-form' );
	if ( ! T || ! root ) return;
	const $ = ( s, el = root ) => el.querySelector( s ), $$ = ( s, el = root ) => [ ...el.querySelectorAll( s ) ];
	const esc = ( s ) => String( s ?? '' ).replace( /[&<>"]/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' } )[ c ] );
	const still = matchMedia( '(prefers-reduced-motion: reduce)' );
	let f = T.recipe, clean = '', busy = false, picks = [], at = 0;
	const r = () => f.r;
	const now = () => JSON.stringify( { ...f, img: 0, view: 0, lesson: 0, status: 0 } );

	/* Drawing ------------------------------------------------------------- */
	const field = ( key, label, more = '', at2 = 'r' ) => `<label class="lab">${ label }<input class="in" data-${ at2 }="${ key }" value="${ esc( at2 === 'r' ? r()[ key ] : f[ key ] ) }" ${ more }></label>`;
	const count = ( key, label, max ) => `<label class="lab">${ label }<input class="in" type="number" min="0" max="${ max }" inputmode="numeric" data-n="${ key }" value="${ r()[ key ] || '' }"></label>`;
	const chips = ( kind, all, on ) => `<div class="chips">${ Object.entries( all ).map( ( [ k, n ] ) => `<button type="button" data-${ kind }="${ k }" aria-pressed="${ on( k ) }">${ esc( n ) }</button>` ).join( '' ) }</div>`;
	const levels = ( kind, n, level ) => `<span class="lv" role="group" aria-label="How much it matters">${ T.levels.map( ( l, k ) => `<button type="button" data-level="${ kind }:${ n }:${ k }" aria-pressed="${ k === level }">${ l }</button>` ).join( '' ) }</span>`;
	const moves = ( kind, n ) => `<span class="mv"><button type="button" data-up="${ kind }:${ n }" aria-label="Move up" ${ n ? '' : 'disabled' }>↑</button><button type="button" data-down="${ kind }:${ n }" aria-label="Move down" ${ n < r()[ kind ].length - 1 ? '' : 'disabled' }>↓</button><button type="button" class="x" data-remove="${ kind }:${ n }" aria-label="Remove">×</button></span>`;
	const ROW = {
		ings: ( i, n ) => `<div class="row"><input class="in name" data-ing="${ n }" aria-label="Ingredient" value="${ esc( i.text ) }">${ i.food === 0 && T.foods.length ? '<small class="new">New to the planner</small>' : '' }${ moves( 'ings', n ) }<input class="in part" data-part="${ n }" aria-label="Part of the recipe" placeholder="Part, like Sauce" value="${ esc( i.part ) }">${ levels( 'ings', n, i.level ) }</div>`,
		tools: ( t, n ) => `<div class="row"><b class="name">${ esc( T.tools[ t.id ] ) }</b>${ moves( 'tools', n ) }<input class="in part" data-or="${ n }" aria-label="What else works" placeholder="or a fork" value="${ esc( t.or ) }">${ levels( 'tools', n, t.level ) }</div>`,
		steps: ( s, n ) => `<div class="row step"><b class="num">${ n + 1 }</b><div class="col"><input class="in" data-stepname="${ n }" aria-label="Step ${ n + 1 }, the short version" placeholder="Short version, like “Heat the pan.”" value="${ esc( s.name ) }"><textarea class="in" rows="2" data-step="${ n }" aria-label="Step ${ n + 1 }, what to do" placeholder="What to do, and what it should look like">${ esc( s.text ) }</textarea><label class="check"><input type="checkbox" data-adult="${ n }" ${ s.adult ? 'checked' : '' }> An adult does this step (heat, knives, or raw meat)</label></div>${ moves( 'steps', n ) }</div>`,
	};
	const key = new WeakMap(); let last = 0;
	const id = ( o ) => key.get( o ) || ( key.set( o, ++last ), last );

	/* Redraw one list: rows glide to their new place, new ones open, old ones fold. */
	const rows = ( kind, first ) => {
		const ul = $( `#${ kind }` ), was = new Map( $$( ':scope>li:not(.gone)', ul ).map( ( li ) => [ li.dataset.k, li.getBoundingClientRect().top ] ) );
		ul.innerHTML = r()[ kind ].map( ( x, n ) => `<li data-k="${ id( x ) }"><div>${ ROW[ kind ]( x, n ) }</div></li>` ).join( '' );
		if ( first || still.matches ) return;
		const ease = { duration: 400, easing: 'cubic-bezier(.3,.7,.3,1)' };
		$$( ':scope>li', ul ).forEach( ( li ) => {
			const top = li.getBoundingClientRect().top;
			if ( ! was.has( li.dataset.k ) ) li.animate( [ { opacity: 0, height: 0, overflow: 'hidden' }, { opacity: 1, height: li.offsetHeight + 'px', overflow: 'hidden' } ], ease );
			else if ( was.get( li.dataset.k ) !== top ) li.animate( [ { transform: `translateY(${ was.get( li.dataset.k ) - top }px)` }, { transform: 'none' } ], ease );
		} );
	};
	const remove = ( kind, n ) => {
		const li = $( `#${ kind }>li:nth-child(${ n + 1 })` ), x = r()[ kind ][ n ];
		const end = () => { const k = r()[ kind ].indexOf( x ); if ( k >= 0 ) r()[ kind ].splice( k, 1 ); rows( kind, true ); if ( kind === 'tools' ) press(); };
		if ( still.matches ) return end();
		li.inert = true;
		li.animate( [ { opacity: 1, height: li.offsetHeight + 'px', overflow: 'hidden' }, { opacity: 0, height: 0, overflow: 'hidden' } ], { duration: 400, easing: 'cubic-bezier(.3,.7,.3,1)', fill: 'forwards' } ).finished.then( end );
	};
	const press = () => {
		$$( '[data-meal]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', r().meal === b.dataset.meal ) );
		$$( '[data-group]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', f.groups.includes( b.dataset.group ) ) );
		$$( '[data-tool]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', r().tools.some( ( t ) => t.id === +b.dataset.tool ) ) );
		$$( '[data-tag]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', r().tags.includes( +b.dataset.tag ) ) );
		$$( '[data-label]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', r().labels.includes( +b.dataset.label ) ) );
		$$( '[data-skill]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', r().skills.includes( +b.dataset.skill ) ) );
	};
	const live = () => [ 'publish', 'future', 'private' ].includes( f.status );
	const photo = () => { $( '#photo' ).innerHTML = `${ f.img ? `<img src="${ esc( f.img ) }" alt="">` : '' }<span>${ f.img ? 'Change the photo' : 'Choose a photo of the finished food' }</span>`; $( '#altbox' ).hidden = ! f.photo; $$( '[data-credit]' ).forEach( ( i ) => ( i.value = f.credit[ i.dataset.credit ] ) ); };
	const bar = () => {
		$( '#bar' ).innerHTML = `${ live() ? '<button type="button" class="btn" data-save="0">Save changes</button>' : `${ T.publish ? '<button type="button" class="btn" data-save="1">Publish</button>' : '' }<button type="button" class="btn lite" data-save="0">Save for later</button>` }${ f.view ? `<a class="btn lite" href="${ esc( f.view ) }" target="_blank" rel="noopener">${ live() ? 'See the page' : 'Preview' }</a>` : '' }<span id="say" role="status"></span>`;
	};
	const draw = () => {
		root.innerHTML = `
		<p class="back"><a href="${ esc( T.edit.replace( /&recipe=.*/, '' ) ) }">All recipes</a></p>
		<h1>${ f.id ? esc( f.title ) : 'Add a recipe' }</h1>
		<div class="cols"><div>
		<section class="box"><h2>The basics</h2>
			${ field( 'title', 'Name', 'maxlength="90" placeholder="Banana oat pancakes"', 'f' ) }
			${ field( 'summary', 'Say it in one line <small>Google shows this too</small>', 'maxlength="160" placeholder="Soft, sweet, and a good use for brown bananas."', 'f' ) }
			<span class="lab">Which meal?</span>${ chips( 'meal', T.meals, ( k ) => r().meal === k ) }
			<span class="lab">Show it under <small>pick as many as fit</small></span>${ chips( 'group', T.groups, ( k ) => f.groups.includes( k ) ) }
			${ field( 'kind', 'Most like <small>used for “More like this”</small>', 'list="kinds" maxlength="40" placeholder="Tacos"' ) }<datalist id="kinds">${ T.kinds.map( ( k ) => `<option value="${ esc( k ) }">` ).join( '' ) }</datalist>
			<span class="lab">Good for</span>${ chips( 'tag', T.tags, ( k ) => r().tags.includes( +k ) ) }
			<span class="lab">Not in it <small>people with allergies may count on these. Changing the food clears them</small></span>${ chips( 'label', T.labels, ( k ) => r().labels.includes( +k ) ) }
			<div class="grid">${ count( 'serves', 'Serves', 100 ) }${ count( 'makes', 'Makes', 500 ) }${ field( 'makes_what', 'Makes what?', 'placeholder="pancakes"' ) }</div>
			<div class="grid">${ count( 'hands', 'Hands-on minutes', 2880 ) }${ count( 'cook', 'Cooking minutes', 2880 ) }${ count( 'wait', 'Waiting minutes', 2880 ) }</div>
		</section>
		<section class="box"><h2>What goes in</h2>
			<p class="hint">Type one at a time, like “1½ cups flour”, then press Enter.</p>
			<div class="adder"><input class="in" id="ingin" autocomplete="off" aria-label="Add an ingredient" placeholder="Amount and food"><button type="button" class="btn" id="ingadd">Add</button><div class="sug" id="sug" hidden></div></div>
			<ul class="rows" id="ings"></ul></section>
		<section class="box"><h2>Steps</h2><ul class="rows" id="steps"></ul><button type="button" class="btn lite" id="stepadd">Add a step</button></section>
		<section class="box"><h2>Tools</h2><p class="hint">Tap what the recipe uses.</p>${ chips( 'tool', T.tools, ( k ) => r().tools.some( ( t ) => t.id === +k ) ) }<ul class="rows" id="tools"></ul></section>
		</div><div>
		<section class="box"><h2>Photo</h2><button type="button" id="photo"></button><div id="altbox">${ field( 'alt', 'What the photo shows <small>for people who cannot see it</small>', 'maxlength="200"', 'f' ) }<label class="lab">Who took it <small>shown at the end of the recipe. Leave empty for your own</small><input class="in" data-credit="by" maxlength="120"></label><label class="lab">Link to the photo<input class="in" data-credit="page" type="url" placeholder="https://"></label><label class="lab">License<select class="in" data-credit="lic"><option value="">None, or our own photo</option>${ T.lics.map( ( l ) => `<option>${ esc( l ) }</option>` ).join( '' ) }</select></label></div></section>
		<section class="box"><h2>For the children</h2>
			${ T.ages.map( ( a, n ) => `<label class="lab">A job for ${ a.toLowerCase() }<textarea class="in" rows="2" data-job="${ n }">${ esc( r().jobs[ n ].job ) }</textarea></label><label class="lab sm">What it practices<input class="in" data-prac="${ n }" value="${ esc( r().jobs[ n ].practices ) }"></label>` ).join( '' ) }
			<span class="lab">Skills they practice</span>${ chips( 'skill', T.skills, ( k ) => r().skills.includes( +k ) ) }</section>
		<section class="box"><h2>Good to know</h2>${ field( 'ahead', 'Make ahead' ) }${ field( 'keep', 'Storing' ) }${ field( 'swap', 'Swaps' ) }${ field( 'cost', 'Costs about <small>dollars for all of it, only what it uses. Leave empty to hide it</small>', 'inputmode="decimal" placeholder="8.50"' ) }${ field( 'by', 'Who wrote it <small>shown on the page</small>', 'maxlength="60" placeholder="Anonymous"' ) }${ field( 'cuisine', 'Kind of food <small>only Google sees this</small>', 'placeholder="Italian"' ) }</section>
		<section class="box"><h2>Fun fact</h2><label class="lab">The fact<textarea class="in" rows="3" data-r="fact">${ esc( r().fact ) }</textarea></label>${ field( 'source', 'Where you checked it <small>never shown</small>' ) }</section>
		${ f.lesson ? `<p class="hint"><a href="${ esc( f.lesson ) }">Change the lesson under the recipe</a></p>` : '' }
		</div></div><div id="bar"></div>`;
		[ 'ings', 'steps', 'tools' ].forEach( ( k ) => rows( k, true ) );
		photo(); bar();
	};
	const say = ( text, bad ) => { const s = $( '#say' ); s.textContent = text; s.className = bad ? 'bad' : ''; s.animate?.( [ { opacity: 0 }, { opacity: 1 } ], 400 ); };

	/* Adding food ----------------------------------------------------------- */
	const FOODS = T.foods.map( ( x ) => [ x, x.toLowerCase() ] );
	const split = ( t ) => { const m = t.trim().match( /^((?:[\d½¼¾⅓⅔⅛⅜⅝⅞][\d½¼¾⅓⅔⅛⅜⅝⅞\/. ]*)?\s*(?:\([^)]*\)\s*)?(?:(?:cups?|tablespoons?|tbsp|teaspoons?|tsp|ounces?|oz|pounds?|lbs?|cans?|jars?|cloves?|slices?|stalks?|sticks?|packets?|pinch(?:es)?)\b)?)\s*(.*)$/i ); return [ m[ 1 ].trim(), m[ 2 ].trim() ]; };
	const suggest = () => {
		const q = split( $( '#ingin' ).value )[ 1 ].toLowerCase();
		picks = q.length < 2 ? [] : FOODS.filter( ( x ) => x[ 1 ].includes( q ) ).sort( ( a, b ) => ( b[ 1 ] === q ) - ( a[ 1 ] === q ) || b[ 1 ].startsWith( q ) - a[ 1 ].startsWith( q ) || a[ 1 ].length - b[ 1 ].length ).slice( 0, 6 ).map( ( x ) => x[ 0 ] );
		at = -1; // Enter keeps what was typed, unless one is picked.
		$( '#sug' ).hidden = ! picks.length;
		$( '#sug' ).innerHTML = picks.map( ( p, n ) => `<button type="button" data-pick="${ n }">${ esc( p ) }</button>` ).join( '' );
	};
	/* The food changed, so nobody has checked the labels against it yet. */
	const unlabel = () => { f.labels_ok = false; if ( r().labels.length ) { r().labels = []; press(); say( 'The food changed, so its “Not in it” labels were cleared. Check them again.' ); } };
	const addFood = ( food ) => {
		const box = $( '#ingin' ), [ amount, typed ] = split( box.value ), name = food || typed;
		if ( name ) {
			r().ings.push( { text: `${ amount } ${ name }`.trim(), level: 0, part: r().ings.at( -1 )?.part || '' } );
			rows( 'ings' );
			unlabel();
			box.value = '';
		}
		picks = []; $( '#sug' ).hidden = true; box.focus();
	};

	/* What people do -------------------------------------------------------- */
	root.addEventListener( 'input', ( e ) => {
		const d = e.target.dataset, v = e.target.value;
		if ( e.target.id === 'ingin' ) suggest();
		else if ( d.credit ) f.credit[ d.credit ] = v;
		else if ( d.f ) f[ d.f ] = v;
		else if ( d.r ) r()[ d.r ] = v;
		else if ( d.n ) r()[ d.n ] = +v || 0;
		else if ( d.ing ) { r().ings[ d.ing ].text = v; delete r().ings[ d.ing ].food; unlabel(); e.target.parentElement.querySelector( '.new' )?.remove(); }
		else if ( d.part ) r().ings[ d.part ].part = v;
		else if ( d.or ) r().tools[ d.or ].or = v;
		else if ( d.stepname ) r().steps[ d.stepname ].name = v;
		else if ( d.step ) r().steps[ d.step ].text = v;
		else if ( d.job ) r().jobs[ d.job ].job = v;
		else if ( d.prac ) r().jobs[ d.prac ].practices = v;
	} );
	root.addEventListener( 'change', ( e ) => { if ( e.target.dataset.adult ) r().steps[ e.target.dataset.adult ].adult = e.target.checked; } );
	root.addEventListener( 'keydown', ( e ) => {
		if ( e.target.id !== 'ingin' ) return;
		if ( e.key === 'Enter' ) { e.preventDefault(); addFood( picks[ at ] ); }
		else if ( picks.length && ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) ) {
			e.preventDefault();
			at = e.key === 'ArrowDown' ? ( at + 1 ) % picks.length : ( at <= 0 ? picks.length : at ) - 1;
			$$( '#sug button' ).forEach( ( b, n ) => b.classList.toggle( 'on', n === at ) );
		} else if ( e.key === 'Escape' ) { picks = []; $( '#sug' ).hidden = true; }
	} );
	const toggle = ( list, x ) => { const n = list.indexOf( x ); if ( n < 0 ) list.push( x ); else list.splice( n, 1 ); };
	root.addEventListener( 'click', ( e ) => {
		const b = e.target.closest( 'button' );
		if ( ! b ) return;
		const d = b.dataset;
		if ( d.meal ) { r().meal = d.meal; press(); }
		else if ( d.group ) { toggle( f.groups, d.group ); press(); }
		else if ( d.tag ) { toggle( r().tags, +d.tag ); press(); }
		else if ( d.label ) { toggle( r().labels, +d.label ); f.labels_ok = true; press(); }
		else if ( d.skill ) { toggle( r().skills, +d.skill ); press(); }
		else if ( d.tool ) { const n = r().tools.findIndex( ( t ) => t.id === +d.tool ); if ( n < 0 ) { r().tools.push( { id: +d.tool, level: 0, or: '' } ); rows( 'tools' ); press(); } else remove( 'tools', n ); }
		else if ( d.level ) { const [ k, n, l ] = d.level.split( ':' ); r()[ k ][ n ].level = +l; $$( 'button', b.parentElement ).forEach( ( x ) => x.setAttribute( 'aria-pressed', x === b ) ); }
		else if ( d.up || d.down ) { const [ k, n ] = ( d.up || d.down ).split( ':' ), list = r()[ k ], to = +n + ( d.up ? -1 : 1 ); [ list[ n ], list[ to ] ] = [ list[ to ], list[ n ] ]; rows( k ); ( $( `[data-${ d.up ? 'up' : 'down' }="${ k }:${ to }"]:enabled` ) || $( `[data-${ d.up ? 'down' : 'up' }="${ k }:${ to }"]` ) )?.focus( { preventScroll: true } ); }
		else if ( d.remove ) { const [ k, n ] = d.remove.split( ':' ); remove( k, +n ); if ( k === 'ings' ) unlabel(); }
		else if ( d.pick ) addFood( picks[ d.pick ] );
		else if ( b.id === 'ingadd' ) addFood( picks[ at ] );
		else if ( b.id === 'stepadd' ) { r().steps.push( { name: '', text: '', adult: false } ); rows( 'steps' ); $( '#steps>li:last-child input' ).focus( { preventScroll: true } ); }
		else if ( b.id === 'photo' ) {
			const w = wp.media( { title: 'A photo of the food', library: { type: 'image' }, button: { text: 'Use this photo' }, multiple: false } );
			w.on( 'select', () => { const p = w.state().get( 'selection' ).first().toJSON(); f.photo = p.id; f.img = ( p.sizes?.medium_large || p.sizes?.large || p ).url; f.alt = p.alt || ''; f.credit = p.hslCredit || { by: '', page: '', lic: '' }; photo(); $( '[data-f=alt]' ).value = f.alt; } );
			w.open();
		} else if ( d.save ) save( d.save === '1' );
	} );

	const save = async ( publish ) => {
		if ( busy ) return;
		busy = true; $$( '#bar button' ).forEach( ( b ) => ( b.disabled = true ) ); say( 'Saving…' );
		let told, bad = true;
		const sent = now();
		try {
			const q = await fetch( T.ajax, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams( { action: 'tmc_recipe_save', nonce: T.nonce, recipe: JSON.stringify( { ...f, publish } ) } ) } );
			const j = await q.json().catch( () => null );
			if ( j?.success ) {
				bad = false; told = publish ? 'Published.' : 'Saved.';
				if ( now() === sent ) { const y = scrollY; f = j.data; draw(); scrollTo( 0, y ); clean = now(); } else { f.id = j.data.id; f.status = j.data.status; f.view = j.data.view; f.lesson = j.data.lesson; bar(); }
				history.replaceState( null, '', T.edit.replace( /recipe=\d+/, 'recipe=' + f.id ) );
			} else told = typeof j?.data === 'string' ? j.data : 'It did not save. Reload the page and sign in again.';
		} catch { told = 'It did not save. Check your connection and try again.'; }
		busy = false; $$( '#bar button' ).forEach( ( b ) => ( b.disabled = false ) ); say( told, bad );
	};
	addEventListener( 'beforeunload', ( e ) => { if ( now() !== clean ) e.preventDefault(); } );
	draw(); clean = now();
} )();
