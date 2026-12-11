<?php
/**
 * MT Aviso de Salida: borra los ajustes al desinstalar el plugin.
 *
 * SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'mt_aviso_salida_opciones' );
