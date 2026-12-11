=== MT Aviso de Salida ===
Contributors: mastertutoriales
Tags: external links, exit notice, safety, links
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.4
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Shows a notice before opening a link to another website, with safety tips for Roblox and Discord links.

== Description ==

When a reader clicks a link that leaves MasterTutoriales, a dialog "Estás saliendo de MasterTutoriales" shows the destination and two buttons: stay here or continue. On Roblox links it reminds readers that nobody will ever ask for their password; on Discord links, that Discord only allows users aged 13 or older.

* Links are not changed: search engines still see the real destination.
* No notice on ads, share buttons or the site's official profiles.
* Clicks with Ctrl/Cmd/Shift/Alt and middle clicks open the link directly.
* "Do not warn me again during this visit" box (sessionStorage, no cookies).
* Only http and https links are handled; the destination is shown as text (never as HTML) and opened with noopener.
* Accessible: native dialog, Esc to close, visible focus, dark mode.
* Optional icon chosen from the Media Library (Settings › MT Aviso de Salida), with its size (32–96 px). The zip ships no images; with no icon chosen, the dialog shows none.

Filters: `mt_aviso_salida_dominios_propios` (domains opened without a notice; a domain matches itself and its subdomains, a domain starting with "=" matches only that exact host) and `mt_aviso_salida_zonas_excluidas`. To exclude a single link, add the `data-mt-sin-aviso` attribute to the link or to a block.

== Changelog ==

= 1.0.4 =
* Settings table no longer marked as a layout table (SonarQube Cloud: Web:S5258), as in the other MT plugins.
* Icon help text: PNG, WebP or JPG. SVG files are not image attachments in WordPress, so they could never be chosen.

= 1.0.3 =
* New settings page (Settings › MT Aviso de Salida): choose the dialog icon from the Media Library and set its size (32–96 px, default 52). With no icon chosen, the dialog shows no icon (the old red "↗" square is gone).
* "Settings" link in the plugins list. Settings are deleted on uninstall.

= 1.0.2 =
* WordPress.com: only wordpress.com itself and its subscription and API hosts open without a notice. Other *.wordpress.com sites (for example blogs linked in comments) now show the notice.
* Readme in English with "Tested up to" (Plugin Check). Asset headers show the current version.
* LICENSE file included in the zip.

= 1.0.1 =
* Plugin URI now points to the shared repository: https://github.com/MasterTutoriales/mt-plugins

= 1.0.0 =
* First version.
