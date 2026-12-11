/*!
 * MT Aviso de Salida 1.0.4 - ajustes
 * SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var campo = $( '#mt-aviso-salida-icono' );
		var vista = $( '#mt-aviso-salida-vista' );
		var quitar = $( '#mt-aviso-salida-quitar' );
		var marco = null;

		$( '#mt-aviso-salida-elegir' ).on( 'click', function ( e ) {
			e.preventDefault();
			if ( ! window.wp || ! wp.media ) {
				return;
			}
			if ( ! marco ) {
				marco = wp.media( {
					title: 'Icono del aviso de salida',
					button: { text: 'Usar este icono' },
					library: { type: 'image' },
					multiple: false
				} );
				marco.on( 'select', function () {
					var adjunto = marco.state().get( 'selection' ).first().toJSON();
					campo.val( adjunto.id );
					vista.find( 'img' ).attr( 'src', adjunto.url );
					vista.show();
					quitar.show();
				} );
			}
			marco.open();
		} );

		quitar.on( 'click', function ( e ) {
			e.preventDefault();
			campo.val( '0' );
			vista.hide().find( 'img' ).attr( 'src', '' );
			quitar.hide();
		} );
	} );
}( jQuery ) );
