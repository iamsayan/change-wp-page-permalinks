/**
 * Settings screen of WP Page Permalink Extension: the URL preview, the
 * structure buttons and saving without a page load.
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

	let saved = '';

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
	const cleanPath = ( path ) => path.trim().replace( /\s+/g, '-' ).replace( /[^\p{L}\p{M}\p{N}\-_.~/]+/gu, '' );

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

		return ( cleanPath( parts[ 0 ] ) + PAGE_TAG + cleanPath( parts[ 1 ] ) )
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

	const onChange = () => {
		updatePreview();
		setStatus( snapshot() === saved ? '' : config.i18n.unsaved );
	};

	const save = async () => {
		const body = new FormData( form );
		body.set( 'action', config.action );

		button.disabled = true;
		setStatus( config.i18n.saving );

		try {
			const response = await fetch( config.ajaxUrl, { method: 'POST', body, credentials: 'same-origin' } );
			const result = await response.json();

			if ( ! result.success ) {
				throw new Error( ( result.data && result.data.message ) || config.i18n.failed );
			}

			// Show what was really saved.
			structure.value = result.data.structure;
			if ( slug ) {
				slug.value = result.data.slug;
				document.getElementById( 'cwpp_add_rewrite_rule_cb' ).checked = result.data.slugOn;
			}
			updatePreview();
			saved = snapshot();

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

	window.addEventListener( 'beforeunload', ( event ) => {
		if ( snapshot() !== saved ) {
			event.preventDefault();
		}
	} );

	updatePreview();
	saved = snapshot();
}() );
