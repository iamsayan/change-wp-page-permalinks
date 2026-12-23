/**
 * Settings screen of WP Page Permalink Extension: the URL preview, the
 * structure buttons, the URL test and saving without a page load.
 *
 * Without this script the form still saves through options.php.
 */
( function () {
	'use strict';

	const config = window.cwppAdmin;
	const form = document.getElementById( 'cwpp-form' );

	if ( ! config || ! form ) {
		return;
	}

	const PAGE_TAG = '%pagename%';

	const structure = document.getElementById( 'cwpp-structure' );
	const structureError = document.getElementById( 'cwpp-structure-error' );
	const phpNote = document.getElementById( 'cwpp-php-note' );
	const slug = document.getElementById( 'cwpp-slug' );
	const presets = document.querySelector( '.cwpp-presets' );
	const preview = document.querySelector( '.cwpp-preview' );
	const status = document.querySelector( '.cwpp-savebar__status' );
	const button = document.getElementById( 'cwpp-save' );
	const siteSlash = preview.dataset.siteSlash === '1';

	const test = document.querySelector( '.cwpp-test' );
	const testButton = test && test.querySelector( '.cwpp-test__button' );
	const testHint = test && test.querySelector( '.cwpp-test__hint' );

	let saved = '';
	let testUrls = config.test.urls;
	let testRun = 0;

	/**
	 * Whether a switch exists on this screen and is on.
	 *
	 * @param {string} key Settings key.
	 * @return {boolean} State.
	 */
	const isOn = ( key ) => {
		const input = document.getElementById( key );
		return Boolean( input && input.checked );
	};

	// The same cleaning as Settings::clean_path() in PHP.
	const cleanPath = ( path ) => decode( path ).replace( /<[^>]*>/g, '' ).trim().replace( /\s+/g, '-' ).replace( /[^\p{L}\p{M}\p{N}\-_.~/]+/gu, '' );

	const decode = ( text ) => {
		try {
			return decodeURIComponent( text );
		} catch ( error ) {
			return text;
		}
	};

	/**
	 * Show the structures that are redirected.
	 *
	 * @param {string[]} structures Old structures.
	 */
	const showOldUrls = ( structures ) => {
		const list = document.querySelector( '.cwpp-old__list' );
		list.textContent = '';
		list.parentElement.hidden = ! structures.length;
		structures.forEach( ( old ) => {
			const code = document.createElement( 'code' );
			code.textContent = old;
			list.append( code, ' ' );
		} );
	};

	/**
	 * Clean a structure like Settings::clean_structure() in PHP.
	 *
	 * @param {string} value Typed value.
	 * @return {string|null} Structure without a leading slash, null when invalid.
	 */
	const cleanStructure = ( value ) => {
		value = value.trim();
		if ( value === '' ) {
			return PAGE_TAG;
		}
		if ( value.startsWith( '.' ) && ! value.includes( '%' ) ) {
			value = PAGE_TAG + value;
		}

		const parts = value.split( PAGE_TAG );
		if ( parts.length !== 2 ) {
			return null;
		}

		// WordPress adds "index.php/" itself.
		const before = cleanPath( parts[ 0 ] ).replace( /^\/*index\.php\//, '' );

		return ( before + PAGE_TAG + cleanPath( parts[ 1 ] ) )
			.replace( /(^|\/)\.+(?=\/)/g, '$1' )
			.replace( /\/+/g, '/' )
			.replace( /^\/|\/$/g, '' );
	};

	/**
	 * Show a URL with the parts the settings add in color.
	 *
	 * @param {HTMLElement} target Element.
	 * @param {Array}       parts  Pairs of text and whether the settings add it.
	 */
	const showUrl = ( target, parts ) => {
		target.textContent = '';

		const home = document.createElement( 'span' );
		home.className = 'cwpp-urls__home';
		home.textContent = preview.dataset.home;
		target.append( home );

		parts.filter( ( [ text ] ) => text ).forEach( ( [ text, custom ] ) => {
			const part = document.createElement( 'span' );
			part.className = custom ? 'cwpp-urls__custom' : '';
			part.textContent = text;
			target.append( part );
		} );
	};

	const updatePreview = () => {
		const clean = cleanStructure( structure.value );
		const custom = isOn( 'cwpp_add_rewrite_rule_cb' );
		const postsSlug = slug ? cleanPath( slug.value ).replace( /\//g, '' ).replace( /^[.-]+|[.-]+$/g, '' ) : '';

		structureError.hidden = clean !== null;
		structureError.textContent = clean === null ? config.i18n.noTag : '';
		structure.setAttribute( 'aria-invalid', String( clean === null ) );
		structure.parentElement.classList.toggle( 'is-invalid', clean === null );
		phpNote.hidden = ! /\.php\d?$/i.test( clean || '' );

		document.querySelectorAll( '[data-needs-custom]' ).forEach( ( row ) => {
			row.hidden = ! custom;
		} );

		presets.querySelectorAll( 'button' ).forEach( ( preset ) => {
			preset.setAttribute( 'aria-pressed', String( clean === cleanStructure( preset.dataset.structure ) ) );
		} );

		if ( clean === null ) {
			return;
		}

		const [ before, after ] = clean.split( PAGE_TAG );

		preview.querySelectorAll( '[data-url]' ).forEach( ( target ) => {
			const isPosts = target.dataset.url === 'posts';
			let slash = siteSlash && ! isOn( isPosts ? 'cwpp_auto_escape_slash_static_cb' : 'cwpp_auto_escape_slash_page_cb' );

			if ( isPosts && custom && postsSlug ) {
				slash = slash || ( ! siteSlash && isOn( 'cwpp_auto_add_slash' ) );
				showUrl( target, [ [ postsSlug, true ], [ slash ? '/' : '', false ] ] );
				return;
			}

			showUrl( target, [ [ before, true ], [ target.dataset.path, false ], [ after, true ], [ slash ? '/' : '', false ] ] );
		} );
	};

	/**
	 * The form as text, to find unsaved changes.
	 *
	 * @return {string} Form values.
	 */
	const snapshot = () => new URLSearchParams( new FormData( form ) ).toString();

	/**
	 * Show a message in the save bar.
	 *
	 * @param {string}   message Message.
	 * @param {string}   state   "saved", "error" or empty.
	 * @param {string[]} details More lines.
	 */
	const setStatus = ( message, state = '', details = [] ) => {
		status.className = 'cwpp-savebar__status' + ( state ? ' is-' + state : '' );
		status.textContent = message;

		if ( details.length ) {
			const list = document.createElement( 'ul' );
			details.forEach( ( detail ) => {
				const item = document.createElement( 'li' );
				item.textContent = detail;
				list.append( item );
			} );
			status.append( list );
		}
	};

	/**
	 * Show or clear the test result of a row in the preview.
	 *
	 * @param {string} key     Row: "page", "child" or "posts".
	 * @param {string} state   "testing", "ok", "error", "unsure" or empty.
	 * @param {string} label   Badge text.
	 * @param {string} message What to do, when there is a problem.
	 */
	const showResult = ( key, state = '', label = '', message = '' ) => {
		const result = preview.querySelector( '[data-row="' + key + '"] .cwpp-urls__result' );
		result.textContent = '';

		if ( state ) {
			const badge = document.createElement( 'span' );
			badge.className = 'cwpp-badge is-' + state;
			badge.textContent = label;
			result.append( badge );
		}
		if ( message ) {
			const text = document.createElement( 'p' );
			text.textContent = message;
			result.append( text );
		}
		result.classList.toggle( 'has-message', Boolean( message ) );
	};

	/**
	 * Allow testing and opening only saved URLs.
	 */
	const updateTest = () => {
		if ( ! test ) {
			return;
		}

		const dirty = snapshot() !== saved;
		testButton.disabled = dirty;
		testHint.hidden = ! dirty;

		Object.entries( testUrls ).forEach( ( [ key, page ] ) => {
			const link = preview.querySelector( '[data-row="' + key + '"] .cwpp-urls__open' );
			link.href = page.url;
			link.hidden = dirty;
			if ( dirty ) {
				showResult( key );
			}
		} );

		if ( dirty ) {
			testRun++;
		}
	};

	/**
	 * Open a URL of this site and find out who answered.
	 *
	 * @param {{id: number, url: string}} page Page.
	 * @return {Promise<Array>} State, badge text and message, see showResult().
	 */
	const testUrl = async ( page ) => {
		const url = new URL( page.url );
		// A new value each time, so no cache answers.
		url.searchParams.set( config.test.parameter, Date.now() );

		let response;
		try {
			response = await fetch( url, { cache: 'no-store', credentials: 'same-origin' } );
		} catch ( error ) {
			return [ 'unsure', config.i18n.unsure, config.i18n.unreachable ];
		}

		const id = response.headers.get( config.test.header );
		if ( id !== null ) {
			if ( Number( id ) === page.id ) {
				return [ 'ok', config.i18n.works ];
			}
			return [ 'error', config.i18n.problem, response.status === 404 ? config.i18n.notFound : config.i18n.wrongPage ];
		}
		if ( response.status === 404 ) {
			return [ 'error', config.i18n.problem, config.i18n.serverError ];
		}
		if ( ! response.ok ) {
			return [ 'error', config.i18n.problem, config.i18n.status.replace( '%s', response.status ) ];
		}
		return [ 'unsure', config.i18n.unsure, config.i18n.unknown ];
	};

	const runTest = async () => {
		if ( ! test ) {
			return;
		}

		const run = ++testRun;

		await Promise.all( Object.entries( testUrls ).map( async ( [ key, page ] ) => {
			showResult( key, 'testing', config.i18n.testing );
			const result = await testUrl( page );
			// A newer run or an edit made this answer old.
			if ( run === testRun ) {
				showResult( key, ...result );
			}
		} ) );
	};

	const onChange = () => {
		updatePreview();
		setStatus( snapshot() === saved ? '' : config.i18n.unsaved );
		updateTest();
	};

	const save = async () => {
		const body = new FormData( form );
		const sent = snapshot();
		body.set( 'action', config.action );

		button.disabled = true;
		setStatus( config.i18n.saving );

		try {
			const response = await fetch( config.ajaxUrl, { method: 'POST', body, credentials: 'same-origin' } );
			const result = await response.json();

			if ( ! result.success ) {
				throw new Error( ( result.data && result.data.message ) || config.i18n.failed );
			}

			showOldUrls( result.data.oldUrls );
			testUrls = result.data.testUrls;

			// Edited while saving: keep the edits, they are not saved yet.
			if ( snapshot() !== sent ) {
				saved = sent;
				onChange();
				return;
			}

			// Show what was really saved.
			structure.value = result.data.structure;
			if ( slug ) {
				slug.value = result.data.slug;
				document.getElementById( 'cwpp_add_rewrite_rule_cb' ).checked = result.data.slugOn;
			}
			updatePreview();
			saved = snapshot();
			updateTest();
			runTest();

			if ( result.data.notices.length ) {
				setStatus( config.i18n.partly, 'error', result.data.notices );
			} else {
				setStatus( config.i18n.saved, 'saved' );
			}
		} catch ( error ) {
			// Anything that is not our own message (a failed request, a page
			// instead of JSON) gets the general one.
			setStatus( error.constructor === Error ? error.message : config.i18n.failed, 'error' );
		} finally {
			button.disabled = false;
		}
	};

	const hint = document.querySelector( '.cwpp-savebar__hint' );
	if ( /Mac|iPhone|iPad/.test( window.navigator.platform ) ) {
		hint.textContent = hint.textContent.replace( 'Ctrl+S', '⌘S' );
	}
	hint.hidden = false;

	presets.hidden = false;
	presets.addEventListener( 'click', ( event ) => {
		const preset = event.target.closest( 'button' );
		if ( preset ) {
			structure.value = preset.dataset.structure;
			onChange();
		}
	} );

	form.addEventListener( 'input', onChange );
	form.addEventListener( 'change', onChange );
	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		if ( ! button.disabled ) {
			save();
		}
	} );

	// Ctrl+S, or ⌘S on a Mac. Layouts without Latin letters, such as Bangla,
	// give another key, so use the place of the S key there.
	document.addEventListener( 'keydown', ( event ) => {
		const key = event.key || '';
		const isS = key.toLowerCase() === 's' || ( event.code === 'KeyS' && ! /^[a-z]$/i.test( key ) );
		if ( ! isS || ! ( event.ctrlKey || event.metaKey ) || event.altKey || event.shiftKey ) {
			return;
		}

		event.preventDefault();
		if ( ! event.repeat ) {
			// Does nothing while a save is running: the button is disabled.
			button.click();
		}
	} );

	window.addEventListener( 'beforeunload', ( event ) => {
		if ( snapshot() !== saved ) {
			event.preventDefault();
		}
	} );

	// The donation link follows the amount. Browsers may restore an earlier choice.
	const amount = document.getElementById( 'cwpp-coffee-amount' );
	const coffee = document.querySelector( '.cwpp-coffee__button' );
	const updateCoffee = () => {
		coffee.href = coffee.dataset.link + amount.value;
	};
	amount.addEventListener( 'change', updateCoffee );
	updateCoffee();

	// The sidebar is sticky. When it is taller than the window, let it scroll
	// until its end is in view, and keep it there.
	const sidebar = document.querySelector( '.cwpp-sidebar' );
	const placeSidebar = () => {
		const top = Math.min( 56, window.innerHeight - sidebar.offsetHeight );
		sidebar.style.setProperty( '--cwpp-sidebar-top', top + 'px' );
	};
	new ResizeObserver( placeSidebar ).observe( sidebar );
	window.addEventListener( 'resize', placeSidebar );

	updatePreview();
	saved = snapshot();

	if ( test ) {
		test.hidden = false;
		updateTest();
		testButton.addEventListener( 'click', runTest );
	}
}() );
