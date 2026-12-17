/**
 * OneDollarLogoMaker – Logo Maker page.
 * Searches go through WordPress (admin-ajax) to the OneDollarLogoMaker.com API.
 * The business name and slogan never leave this browser except in the
 * "Get this logo" link the user clicks.
 */
( function () {
	'use strict';

	var data = window.odlmData || {};
	var t = data.i18n || {};
	var form = document.getElementById( 'odlm-form' );
	if ( ! form ) {
		return;
	}
	var els = {
		name: document.getElementById( 'odlm-name' ),
		slogan: document.getElementById( 'odlm-slogan' ),
		query: document.getElementById( 'odlm-query' ),
		category: document.getElementById( 'odlm-category' ),
		status: document.getElementById( 'odlm-status' ),
		results: document.getElementById( 'odlm-results' ),
		pager: document.getElementById( 'odlm-pager' ),
	};
	var state = { q: '', category: '', page: 1, totalPages: 1, cards: [] };
	var svgCache = {};

	function post( action, params ) {
		var body = new URLSearchParams();
		body.append( 'action', action );
		body.append( 'nonce', data.nonce );
		Object.keys( params ).forEach( function ( k ) {
			body.append( k, params[ k ] );
		} );
		return fetch( data.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body } )
			.then( function ( r ) {
				return r.json().catch( function () {
					return { success: false, data: { message: t.error } };
				} );
			} );
	}

	function setStatus( text, isError ) {
		els.status.textContent = text || '';
		els.status.classList.toggle( 'is-error', !! isError );
	}

	function name() {
		return ( els.name.value || '' ).trim().slice( 0, 40 );
	}
	function slogan() {
		return ( els.slogan.value || '' ).trim().slice( 0, 60 );
	}

	/* ------------ put the business name into a template's SVG ------------ */
	var NAME_RE = /logo\s*text(\s*here)?|your\s*(business|company|brand)(\s*name)?|company\s*name|brand\s*name|business\s*name/i;
	var SLOGAN_RE = /slogan|tag\s*line|your\s*text\s*here/i;

	function textOf( el ) {
		return ( el.textContent || '' ).replace( /\s+/g, ' ' ).trim();
	}
	function fontSizeOf( el ) {
		var v = parseFloat( window.getComputedStyle( el ).fontSize );
		return isFinite( v ) ? v : 0;
	}
	function svgBox( svg, el ) {
		if ( ! el ) {
			return null;
		}
		try {
			var r = el.getBoundingClientRect();
			if ( ! r.width && ! r.height ) {
				return null;
			}
			var inv = svg.getScreenCTM().inverse();
			var p = function ( x, y ) {
				var pt = svg.createSVGPoint();
				pt.x = x;
				pt.y = y;
				return pt.matrixTransform( inv );
			};
			var a = p( r.left, r.top );
			var b = p( r.right, r.bottom );
			return { x0: Math.min( a.x, b.x ), x1: Math.max( a.x, b.x ), y0: Math.min( a.y, b.y ), y1: Math.max( a.y, b.y ) };
		} catch ( e ) {
			return null;
		}
	}
	function artBox( svg ) {
		var vb = svg.viewBox && svg.viewBox.baseVal;
		var box = null;
		svg.querySelectorAll( 'path,polygon,rect,circle,ellipse,polyline,line,use' ).forEach( function ( el ) {
			if ( el.closest( 'defs,clipPath,mask,pattern,symbol,text' ) ) {
				return;
			}
			var b = svgBox( svg, el );
			if ( ! b ) {
				return;
			}
			if ( vb && vb.width && b.x1 - b.x0 >= vb.width * 0.9 && b.y1 - b.y0 >= vb.height * 0.9 ) {
				return; // background
			}
			box = box ? { x0: Math.min( box.x0, b.x0 ), x1: Math.max( box.x1, b.x1 ), y0: Math.min( box.y0, b.y0 ), y1: Math.max( box.y1, b.y1 ) } : b;
		} );
		return box;
	}
	function setText( el, value, maxWidth ) {
		if ( ! el ) {
			return;
		}
		var bb = null;
		try {
			bb = el.getBBox();
		} catch ( e ) {}
		var firstSpan = el.querySelector( 'tspan' );
		var y = el.getAttribute( 'y' ) !== null ? el.getAttribute( 'y' ) : ( firstSpan ? firstSpan.getAttribute( 'y' ) : null );
		var wasUpper = textOf( el ) === textOf( el ).toUpperCase();
		var size = fontSizeOf( firstSpan || el );
		var fill = firstSpan ? window.getComputedStyle( firstSpan ).fill : null;
		while ( el.firstChild ) {
			el.removeChild( el.firstChild );
		}
		el.textContent = wasUpper ? value.toUpperCase() : value;
		if ( bb && bb.width ) {
			el.setAttribute( 'x', String( bb.x + bb.width / 2 ) );
			el.setAttribute( 'text-anchor', 'middle' );
			el.removeAttribute( 'dx' );
			el.style.textAnchor = 'middle';
		}
		if ( y !== null ) {
			el.setAttribute( 'y', y );
		}
		if ( size ) {
			el.style.fontSize = size + 'px';
		}
		if ( fill && fill !== 'none' ) {
			el.style.fill = fill;
		}
		try {
			var nb = el.getBBox();
			var limit = Math.max( maxWidth || 0, bb ? bb.width * 1.15 : 0 );
			if ( limit && nb.width > limit && size ) {
				el.style.fontSize = ( size * limit / nb.width ) + 'px';
			}
		} catch ( e ) {}
	}
	function centerAt( svg, el, cx ) {
		var b = svgBox( svg, el );
		if ( ! b ) {
			return;
		}
		var shift = cx - ( b.x0 + b.x1 ) / 2;
		if ( Math.abs( shift ) < 0.5 ) {
			return;
		}
		try {
			var m = svg.getScreenCTM().inverse().multiply( el.getScreenCTM() );
			var scale = Math.hypot( m.a, m.b ) || 1;
			el.querySelectorAll( 'tspan[x]' ).forEach( function ( s ) {
				s.setAttribute( 'x', String( ( parseFloat( s.getAttribute( 'x' ) ) || 0 ) + shift / scale ) );
			} );
			el.setAttribute( 'x', String( ( parseFloat( el.getAttribute( 'x' ) || '0' ) || 0 ) + shift / scale ) );
		} catch ( e ) {}
	}

	function paint( host, svgText ) {
		var doc = new window.DOMParser().parseFromString( svgText, 'image/svg+xml' );
		var src = doc.documentElement;
		if ( ! src || src.nodeName.toLowerCase() !== 'svg' || doc.getElementsByTagName( 'parsererror' ).length ) {
			return false;
		}
		var shadow = host.shadowRoot || host.attachShadow( { mode: 'open' } );
		while ( shadow.firstChild ) {
			shadow.removeChild( shadow.firstChild );
		}
		var style = document.createElement( 'style' );
		style.textContent = ':host{display:grid;place-items:center;width:100%;height:100%}svg{width:86%;height:86%;display:block}';
		shadow.appendChild( style );
		var svg = document.importNode( src, true );
		svg.removeAttribute( 'width' );
		svg.removeAttribute( 'height' );
		svg.setAttribute( 'preserveAspectRatio', 'xMidYMid meet' );
		shadow.appendChild( svg );

		var texts = Array.prototype.slice.call( svg.querySelectorAll( 'text' ) ).filter( function ( n ) {
			return textOf( n );
		} );
		var nameEl = texts.find( function ( n ) {
			return NAME_RE.test( textOf( n ) );
		} );
		if ( ! nameEl && texts.length ) {
			// no "logo text" placeholder: use the biggest text, unless it is the slogan
			// (some templates draw the name as shapes, so only a slogan is editable)
			nameEl = texts.filter( function ( n ) {
				return ! SLOGAN_RE.test( textOf( n ) );
			} ).sort( function ( a, b ) {
				return fontSizeOf( b ) - fontSizeOf( a );
			} )[ 0 ];
		}
		var sloganEl = texts.find( function ( n ) {
			return n !== nameEl && SLOGAN_RE.test( textOf( n ) );
		} ) || texts.find( function ( n ) {
			return n !== nameEl;
		} );
		var vb = svg.viewBox && svg.viewBox.baseVal;
		var maxW = vb && vb.width ? vb.width * 0.92 : 0;
		var nameBox = svgBox( svg, nameEl );
		var sloganBox = svgBox( svg, sloganEl );
		var n = name() || t.yourName;
		if ( nameEl ) {
			setText( nameEl, n, maxW );
		}
		if ( sloganEl ) {
			if ( slogan() ) {
				setText( sloganEl, slogan(), maxW );
			} else if ( SLOGAN_RE.test( textOf( sloganEl ) ) ) {
				sloganEl.style.display = 'none';
			}
		}
		var art = artBox( svg );
		[ [ nameEl, nameBox ], [ sloganEl, sloganBox ] ].forEach( function ( pair ) {
			var el = pair[ 0 ];
			var before = pair[ 1 ];
			if ( ! el || ! before || ! art ) {
				return;
			}
			var overlap = Math.min( before.x1, art.x1 ) - Math.max( before.x0, art.x0 );
			var stacked = overlap > Math.min( before.x1 - before.x0, art.x1 - art.x0 ) * 0.5;
			if ( stacked ) {
				centerAt( svg, el, ( art.x0 + art.x1 ) / 2 );
			}
		} );
		return true;
	}

	/* ------------------------------ results ------------------------------ */
	function getLink( card ) {
		var url;
		try {
			url = new URL( card.pageUrl );
		} catch ( e ) {
			return '#';
		}
		// Shows in the site's analytics as visits from this plugin.
		url.searchParams.set( 'utm_source', 'wordpress' );
		url.searchParams.set( 'utm_medium', 'plugin' );
		// Name and slogan go after "#": browsers never send that part to any
		// server, and the template page reads it to show the preview.
		var preview = new URLSearchParams();
		if ( name() ) {
			preview.set( 'name', name() );
		}
		if ( slogan() ) {
			preview.set( 'slogan', slogan() );
		}
		url.hash = preview.toString();
		return url.toString();
	}

	function cardEl( card ) {
		var li = document.createElement( 'div' );
		li.className = 'odlm-card';

		var thumb = document.createElement( 'div' );
		thumb.className = 'odlm-thumb is-loading';
		var host = document.createElement( 'div' );
		host.className = 'odlm-art';
		thumb.appendChild( host );
		li.appendChild( thumb );

		var meta = document.createElement( 'div' );
		meta.className = 'odlm-meta';
		var title = document.createElement( 'h3' );
		title.className = 'odlm-name';
		title.textContent = card.name;
		var sub = document.createElement( 'p' );
		sub.className = 'odlm-sub';
		sub.textContent = [ card.categoryLabel, card.price === '0.00' ? t.free : t.from ].filter( Boolean ).join( ' · ' );
		meta.appendChild( title );
		meta.appendChild( sub );
		li.appendChild( meta );

		var a = document.createElement( 'a' );
		a.className = 'button button-primary odlm-get';
		a.target = '_blank';
		a.rel = 'noopener noreferrer';
		a.textContent = t.getLogo;
		a.title = t.getLogoHelp;
		a.href = getLink( card );
		a.addEventListener( 'click', function () {
			a.href = getLink( card ); // name may have changed since rendering
		} );
		li.appendChild( a );

		card.host = host;
		card.thumb = thumb;
		return li;
	}

	function loadArt( card ) {
		var done = function ( svgText ) {
			card.thumb.classList.remove( 'is-loading' );
			if ( svgText && paint( card.host, svgText ) ) {
				return;
			}
			card.thumb.classList.add( 'is-missing' );
		};
		if ( svgCache[ card.slug ] ) {
			done( svgCache[ card.slug ] );
			return Promise.resolve();
		}
		return post( 'odlm_svg', { slug: card.slug } ).then( function ( res ) {
			if ( res && res.success && res.data && res.data.svg ) {
				svgCache[ card.slug ] = res.data.svg;
				done( res.data.svg );
			} else {
				done( null );
			}
		} ).catch( function () {
			done( null );
		} );
	}

	// a few at a time, so the site and the service are not flooded
	function loadAll( cards ) {
		var queue = cards.slice();
		var workers = [ 0, 1, 2, 3 ].map( function () {
			var next = function () {
				var c = queue.shift();
				return c ? loadArt( c ).then( next ) : Promise.resolve();
			};
			return next();
		} );
		return Promise.all( workers );
	}

	function repaint() {
		state.cards.forEach( function ( c ) {
			if ( svgCache[ c.slug ] && c.host && c.host.isConnected ) {
				paint( c.host, svgCache[ c.slug ] );
			}
		} );
	}

	function renderPager() {
		els.pager.textContent = '';
		if ( state.totalPages <= 1 ) {
			return;
		}
		var mk = function ( label, page, disabled ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'button';
			b.textContent = label;
			b.disabled = disabled;
			b.addEventListener( 'click', function () {
				search( page );
				window.scrollTo( { top: 0, behavior: 'smooth' } );
			} );
			return b;
		};
		els.pager.appendChild( mk( t.prev, state.page - 1, state.page <= 1 ) );
		els.pager.appendChild( mk( t.next, state.page + 1, state.page >= state.totalPages ) );
	}

	function search( page ) {
		state.q = ( els.query.value || '' ).trim().slice( 0, 60 );
		state.category = els.category.value || '';
		if ( ! state.q && ! state.category ) {
			setStatus( t.needQuery, true );
			els.query.focus();
			return;
		}
		state.page = page || 1;
		setStatus( t.searching );
		els.results.setAttribute( 'aria-busy', 'true' );
		post( 'odlm_search', { q: state.q, category: state.category, page: state.page } ).then( function ( res ) {
			els.results.removeAttribute( 'aria-busy' );
			if ( ! res || ! res.success ) {
				setStatus( ( res && res.data && res.data.message ) || t.error, true );
				return;
			}
			var d = res.data;
			state.totalPages = d.totalPages || 1;
			state.cards = d.logos || [];
			els.results.textContent = '';
			if ( ! state.cards.length ) {
				setStatus( t.noResults );
				renderPager();
				return;
			}
			setStatus( t.found.replace( '%1$s', String( d.total ) ).replace( '%2$s', String( state.page ) ).replace( '%3$s', String( state.totalPages ) ) );
			var frag = document.createDocumentFragment();
			state.cards.forEach( function ( c ) {
				frag.appendChild( cardEl( c ) );
			} );
			els.results.appendChild( frag );
			renderPager();
			loadAll( state.cards );
		} ).catch( function () {
			els.results.removeAttribute( 'aria-busy' );
			setStatus( t.error, true );
		} );
	}

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		search( 1 );
	} );

	// live preview: update the names on the logos as the user types
	var timer = null;
	[ els.name, els.slogan ].forEach( function ( input ) {
		input.addEventListener( 'input', function () {
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				repaint();
				state.cards.forEach( function ( c ) {
					var a = c.thumb && c.thumb.parentNode && c.thumb.parentNode.querySelector( '.odlm-get' );
					if ( a ) {
						a.href = getLink( c );
					}
				} );
			}, 250 );
		} );
	} );
}() );
