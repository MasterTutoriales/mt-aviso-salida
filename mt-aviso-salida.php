<?php
/**
 * Plugin Name:       MT Aviso de Salida
 * Plugin URI:        https://github.com/MasterTutoriales/mt-plugins
 * Description:       Muestra un aviso antes de abrir un enlace a otro sitio («Estás saliendo de MasterTutoriales»), con consejos de seguridad para enlaces de Roblox y Discord. No cambia los enlaces (los buscadores siguen viendo el destino real) y no toca los anuncios.
 * Version:           1.0.4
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

define( 'MT_AVISO_SALIDA_VERSION', '1.0.4' );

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

	// Icono elegido en Ajustes › MT Aviso de Salida. Sin icono elegido, el aviso no muestra ninguno.
	$opciones = mt_aviso_salida_opciones();
	$icono    = mt_aviso_salida_icono_url( $opciones['icono'] );
	if ( '' !== $icono ) {
		$config['icono']    = $icono;
		$config['iconoTam'] = $opciones['icono_tam'];
	}

	wp_add_inline_script( 'mt-aviso-salida', 'window.mtAvisoSalida=' . wp_json_encode( $config ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'mt_aviso_salida_assets' );

/*
 * Ajustes › MT Aviso de Salida: icono del aviso.
 *
 * El icono se elige en la Biblioteca de medios del sitio; el plugin solo guarda
 * el ID del adjunto. Así el zip no incluye imágenes de terceros. Sin icono
 * elegido, el aviso no muestra ninguno.
 */

/**
 * Opciones guardadas, con valores por defecto.
 *
 * @return array{icono:int,icono_tam:int}
 */
function mt_aviso_salida_opciones() {
	$guardadas = get_option( 'mt_aviso_salida_opciones', array() );
	$guardadas = is_array( $guardadas ) ? $guardadas : array();

	return array(
		'icono'     => isset( $guardadas['icono'] ) ? absint( $guardadas['icono'] ) : 0,
		'icono_tam' => isset( $guardadas['icono_tam'] ) ? mt_aviso_salida_tam( $guardadas['icono_tam'] ) : 52,
	);
}

/**
 * Tamaño del icono en píxeles, entre 32 y 96.
 *
 * @param mixed $valor Valor recibido.
 * @return int
 */
function mt_aviso_salida_tam( $valor ) {
	return max( 32, min( 96, absint( $valor ) ) );
}

/**
 * URL del icono si el adjunto existe y es una imagen; si no, cadena vacía.
 *
 * @param int $id ID del adjunto.
 * @return string
 */
function mt_aviso_salida_icono_url( $id ) {
	$id = absint( $id );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, 'full' );
	return $url ? esc_url_raw( $url ) : '';
}

/**
 * Registra la opción con su función de saneado.
 */
function mt_aviso_salida_registrar_ajustes() {
	register_setting(
		'mt_aviso_salida',
		'mt_aviso_salida_opciones',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mt_aviso_salida_sanear',
			'default'           => array(),
		)
	);
}
add_action( 'admin_init', 'mt_aviso_salida_registrar_ajustes' );

/**
 * Sanea lo enviado desde la página de ajustes.
 *
 * @param mixed $entrada Datos del formulario.
 * @return array{icono:int,icono_tam:int}
 */
function mt_aviso_salida_sanear( $entrada ) {
	$entrada = is_array( $entrada ) ? $entrada : array();
	$icono   = isset( $entrada['icono'] ) ? absint( $entrada['icono'] ) : 0;

	if ( $icono && ! wp_attachment_is_image( $icono ) ) {
		$icono = 0;
	}

	return array(
		'icono'     => $icono,
		'icono_tam' => isset( $entrada['icono_tam'] ) ? mt_aviso_salida_tam( $entrada['icono_tam'] ) : 52,
	);
}

/**
 * Añade la página en Ajustes.
 */
function mt_aviso_salida_menu() {
	add_options_page(
		'MT Aviso de Salida',
		'MT Aviso de Salida',
		'manage_options',
		'mt-aviso-salida',
		'mt_aviso_salida_pagina'
	);
}
add_action( 'admin_menu', 'mt_aviso_salida_menu' );

/**
 * Enlace «Ajustes» en la lista de plugins.
 *
 * @param array $enlaces Enlaces de la fila del plugin.
 * @return array
 */
function mt_aviso_salida_enlace_ajustes( $enlaces ) {
	$url = admin_url( 'options-general.php?page=mt-aviso-salida' );
	array_unshift( $enlaces, '<a href="' . esc_url( $url ) . '">Ajustes</a>' );
	return $enlaces;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mt_aviso_salida_enlace_ajustes' );

/**
 * Carga el selector de la Biblioteca de medios solo en la página de ajustes.
 *
 * @param string $hook Página actual del escritorio.
 */
function mt_aviso_salida_admin_assets( $hook ) {
	if ( 'settings_page_mt-aviso-salida' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'mt-aviso-salida-admin',
		plugin_dir_url( __FILE__ ) . 'assets/mt-aviso-salida-admin.js',
		array( 'jquery' ),
		MT_AVISO_SALIDA_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'mt_aviso_salida_admin_assets' );

/**
 * Página de ajustes.
 */
function mt_aviso_salida_pagina() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o   = mt_aviso_salida_opciones();
	$url = mt_aviso_salida_icono_url( $o['icono'] );
	?>
	<div class="wrap">
		<h1>MT Aviso de Salida</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'mt_aviso_salida' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row">Icono del aviso</th>
					<td>
						<input type="hidden" id="mt-aviso-salida-icono" name="mt_aviso_salida_opciones[icono]" value="<?php echo esc_attr( (string) $o['icono'] ); ?>">
						<div id="mt-aviso-salida-vista" style="margin-bottom:8px;<?php echo $url ? '' : 'display:none;'; ?>">
							<img<?php echo $url ? ' src="' . esc_url( $url ) . '"' : ''; ?> alt="" style="width:64px;height:64px;object-fit:contain;border:1px solid #dcdcde;border-radius:8px;padding:6px;background:#fff;">
						</div>
						<button type="button" class="button" id="mt-aviso-salida-elegir">Elegir de la Biblioteca de medios</button>
						<button type="button" class="button-link button-link-delete" id="mt-aviso-salida-quitar" style="margin-left:8px;<?php echo $url ? '' : 'display:none;'; ?>">Quitar icono</button>
						<p class="description">Imagen cuadrada (PNG, WebP o JPG; WordPress no acepta SVG como imagen), mejor de 96 × 96 px. Sin icono elegido, el aviso se muestra sin icono.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mt-aviso-salida-tam">Tamaño del icono</label></th>
					<td>
						<input type="number" id="mt-aviso-salida-tam" name="mt_aviso_salida_opciones[icono_tam]" value="<?php echo esc_attr( (string) $o['icono_tam'] ); ?>" min="32" max="96" step="4" class="small-text"> px
						<p class="description">Entre 32 y 96 px. Por defecto, 52.</p>
					</td>
				</tr>
			</table>
			<?php submit_button( 'Guardar cambios' ); ?>
		</form>
	</div>
	<?php
}
