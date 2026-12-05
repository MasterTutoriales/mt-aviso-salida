<?php
/**
 * Plugin Name:       MT Aviso de Salida
 * Plugin URI:        https://github.com/MasterTutoriales/mt-plugins
 * Description:       Muestra un aviso antes de abrir un enlace a otro sitio («Estás saliendo de MasterTutoriales»), con consejos de seguridad para enlaces de Roblox y Discord. No cambia los enlaces (los buscadores siguen viendo el destino real) y no toca los anuncios.
 * Version:           1.0.2
 * Author:            Angel I. Matos Rivas
 * Author URI:        https://mastertutoriales.com/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Update URI:        false
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Text Domain:       mt-aviso-salida
 *
 * SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 * SPDX-License-Identifier: GPL-3.0-or-later
 *
 * MT Aviso de Salida - Aviso antes de abrir enlaces externos en MasterTutoriales
 * Copyright (C) 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MT_AVISO_SALIDA_VERSION', '1.0.2' );

/**
 * Carga el CSS y el JS solo en la parte pública.
 */
function mt_aviso_salida_assets() {
	if ( is_admin() || is_feed() || is_embed() ) {
		return;
	}

	$url = plugin_dir_url( __FILE__ );

	wp_enqueue_style( 'mt-aviso-salida', $url . 'assets/mt-aviso-salida.css', array(), MT_AVISO_SALIDA_VERSION );
	wp_enqueue_script(
		'mt-aviso-salida',
		$url . 'assets/mt-aviso-salida.js',
		array(),
		MT_AVISO_SALIDA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	/*
	 * Dominios que se abren sin aviso: el propio sitio y los servicios
	 * de WordPress.com que usa (suscripción, inicio de sesión).
	 * Un dominio vale también para sus subdominios; con «=» delante, solo ese nombre exacto
	 * (así los blogs de terceros en *.wordpress.com siguen mostrando el aviso).
	 */
	$propios = array(
		wp_parse_url( home_url(), PHP_URL_HOST ),
		'=wordpress.com',
		'=subscribe.wordpress.com',
		'=public-api.wordpress.com',
		'wp.com',
		'gravatar.com',
	);

	/*
	 * Zonas en las que no se muestra el aviso: botones para compartir,
	 * perfiles oficiales de MasterTutoriales, anuncios y barra de administración.
	 */
	$zonas = array(
		'.sharedaddy',
		'.sd-sharing-enabled',
		'.wp-block-social-links',
		'.mt-follow-buttons',
		'.mt-pref-google-wrap',
		'.mt-anuncio',
		'ins.adsbygoogle',
		'#wpadminbar',
		'.jetpack-subscribe-floating-button',
		'[data-mt-sin-aviso]',
	);

	$config = array(
		'propios' => array_values( array_unique( array_filter( (array) apply_filters( 'mt_aviso_salida_dominios_propios', $propios ) ) ) ),
		'zonas'   => implode( ',', (array) apply_filters( 'mt_aviso_salida_zonas_excluidas', $zonas ) ),
		'sitio'   => get_bloginfo( 'name' ),
	);

	wp_add_inline_script( 'mt-aviso-salida', 'window.mtAvisoSalida=' . wp_json_encode( $config ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'mt_aviso_salida_assets' );
