/*!
 * MT Aviso de Salida 1.0.4
 * SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
( function () {
	'use strict';

	var cfg = window.mtAvisoSalida || {};
	var propios = ( cfg.propios || [] ).map( function ( d ) {
		return String( d ).toLowerCase().replace( /^(=?)www\./, '$1' );
	} );
	var zonas = cfg.zonas || '';
	var sitio = cfg.sitio || 'MasterTutoriales';
	var CLAVE = 'mt-aviso-salida-off';
	var dialogo = null;
	var enlaceActual = null;

	if ( typeof window.HTMLDialogElement !== 'function' ) {
		return; // Navegador antiguo: los enlaces funcionan como siempre.
	}

	function avisoDesactivado() {
		try {
			return window.sessionStorage.getItem( CLAVE ) === '1';
		} catch ( e ) {
			return false;
		}
	}

	function esPropio( host ) {
		host = host.toLowerCase().replace( /^www\./, '' );
		for ( var i = 0; i < propios.length; i++ ) {
			var d = propios[ i ];
			if ( d.charAt( 0 ) === '=' ) {
				if ( host === d.slice( 1 ) ) {
					return true; // «=dominio»: solo ese nombre exacto, sin subdominios.
				}
			} else if ( host === d || host.slice( -( d.length + 1 ) ) === '.' + d ) {
				return true;
			}
		}
		return false;
	}

	function nota( host ) {
		host = host.toLowerCase().replace( /^www\./, '' );
		if ( host === 'roblox.com' || /\.roblox\.com$/.test( host ) ) {
			return 'Es la web oficial de Roblox. Nunca compartas tu contraseña: nadie de Roblox ni de ' + sitio + ' te la pedirá.';
		}
		if ( /(^|\.)discord\.(gg|com)$/.test( host ) || host === 'discordapp.com' ) {
			return 'Discord solo admite usuarios de 13 años o más. Si eres menor, pide ayuda a un adulto.';
		}
		return '';
	}

	function crear() {
		var d = document.createElement( 'dialog' );
		d.className = 'mt-salida';
		d.setAttribute( 'aria-labelledby', 'mt-salida-titulo' );
		d.setAttribute( 'aria-describedby', 'mt-salida-texto' );
		d.innerHTML =
			'<div class="mt-salida__caja">' +
				'<p class="mt-salida__titulo" id="mt-salida-titulo"></p>' +
				'<p class="mt-salida__texto" id="mt-salida-texto">Este enlace te lleva a otro sitio web. Nosotros no controlamos su contenido.</p>' +
				'<p class="mt-salida__url"></p>' +
				'<p class="mt-salida__nota" hidden></p>' +
				'<label class="mt-salida__recordar"><input type="checkbox"> No volver a avisarme en esta visita</label>' +
				'<div class="mt-salida__botones">' +
					'<button type="button" class="mt-salida__boton mt-salida__boton--quedarse" value="cancelar"></button>' +
					'<button type="button" class="mt-salida__boton mt-salida__boton--seguir" value="seguir"></button>' +
				'</div>' +
			'</div>';
		if ( cfg.icono ) {
			// Icono elegido en Ajustes (Biblioteca de medios). Sin icono, no se muestra ninguno.
			var tam = parseInt( cfg.iconoTam, 10 ) || 52;
			var icono = document.createElement( 'img' );
			icono.className = 'mt-salida__icono';
			icono.src = cfg.icono;
			icono.alt = '';
			icono.width = tam;
			icono.height = tam;
			icono.decoding = 'async';
			var caja = d.querySelector( '.mt-salida__caja' );
			caja.insertBefore( icono, caja.firstChild );
		}
		d.querySelector( '.mt-salida__titulo' ).textContent = 'Estás saliendo de ' + sitio;
		d.querySelector( '.mt-salida__boton--quedarse' ).textContent = 'Quedarme aquí';

		d.querySelector( '.mt-salida__boton--quedarse' ).addEventListener( 'click', function () {
			d.close( 'cancelar' );
		} );
		d.querySelector( '.mt-salida__boton--seguir' ).addEventListener( 'click', seguir );
		d.addEventListener( 'click', function ( e ) {
			if ( e.target === d ) {
				d.close( 'cancelar' ); // Clic fuera de la caja.
			}
		} );
		d.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'mt-salida-abierto' );
			if ( d.returnValue !== 'seguir' && enlaceActual && enlaceActual.focus ) {
				enlaceActual.focus( { preventScroll: true } );
			}
		} );
		document.body.appendChild( d );
		return d;
	}

	function seguir() {
		var a = enlaceActual;
		if ( ! a ) {
			dialogo.close( 'cancelar' );
			return;
		}
		if ( dialogo.querySelector( '.mt-salida__recordar input' ).checked ) {
			try {
				window.sessionStorage.setItem( CLAVE, '1' );
			} catch ( e ) {}
		}
		dialogo.close( 'seguir' );

		var destino = a.target && a.target !== '_self' ? a.target : '';
		if ( destino ) {
			var rel = ( a.getAttribute( 'rel' ) || '' ).toLowerCase();
			var opciones = rel.indexOf( 'noreferrer' ) > -1 ? 'noopener,noreferrer' : 'noopener';
			window.open( a.href, destino === '_blank' ? '_blank' : destino, opciones );
		} else {
			window.location.assign( a.href );
		}
	}

	function abrir( a, url ) {
		dialogo = dialogo || crear();
		enlaceActual = a;

		var caja = dialogo.querySelector( '.mt-salida__url' );
		caja.textContent = '';
		var dominio = document.createElement( 'strong' );
		dominio.textContent = url.hostname.replace( /^www\./, '' );
		var resto = document.createElement( 'span' );
		resto.textContent = ( url.pathname + url.search ).replace( /^\/$/, '' );
		caja.appendChild( dominio );
		caja.appendChild( resto );

		var n = nota( url.hostname );
		var parrafo = dialogo.querySelector( '.mt-salida__nota' );
		parrafo.textContent = n;
		parrafo.hidden = ! n;

		dialogo.querySelector( '.mt-salida__recordar input' ).checked = false;
		dialogo.querySelector( '.mt-salida__boton--seguir' ).textContent = 'Continuar a ' + url.hostname.replace( /^www\./, '' );

		document.documentElement.classList.add( 'mt-salida-abierto' );
		dialogo.showModal();
		dialogo.querySelector( '.mt-salida__boton--seguir' ).focus();
	}

	document.addEventListener( 'click', function ( e ) {
		if ( e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return; // Clic con modificadores o con la rueda: el usuario decide.
		}
		var a = e.target && e.target.closest ? e.target.closest( 'a[href]' ) : null;
		if ( ! a || a.hasAttribute( 'download' ) ) {
			return;
		}
		var url;
		try {
			url = new URL( a.href, window.location.href );
		} catch ( err ) {
			return;
		}
		if ( ( url.protocol !== 'http:' && url.protocol !== 'https:' ) || esPropio( url.hostname ) ) {
			return;
		}
		if ( zonas && a.closest( zonas ) ) {
			return;
		}
		if ( avisoDesactivado() ) {
			return;
		}
		e.preventDefault();
		abrir( a, url );
	} );
}() );
