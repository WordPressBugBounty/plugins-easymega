<?php
/*
Plugin Name: EasyMega
Plugin URI: https://www.famethemes.com
Description: The EasyMega plugin helps you create mega menu easily, beautifully in any themes. Using the lightweight live Customizer system.
Author: famethemes
Author URI: https://www.famethemes.com
Version: 1.2.1
Requires at least: 4.7
Text Domain: easymega
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

if (! defined('ABSPATH')) exit; // Exit if accessed directly



if (! class_exists('EasyMega')) {
	class EasyMega
	{

		function __construct()
		{
			include EASYMEGA_PATH . 'inc/sanitize.php';
			include EASYMEGA_PATH . 'inc/admin.php';
			include EASYMEGA_PATH . 'inc/class-mega-item.php';
			include EASYMEGA_PATH . 'inc/menu.php';
			include EASYMEGA_PATH . 'inc/settings.php';
			include EASYMEGA_PATH . 'inc/theme-supports.php';

			if (is_admin()) {
				include EASYMEGA_PATH . 'inc/dashboard.php';
			}
			if (! is_admin()) {
				add_action('wp_enqueue_scripts', array($this, 'scripts'), 3);
			}

			add_action('wp_ajax_easymega_load_posts', array(__CLASS__, 'ajax_load_posts'));
			add_action('wp_ajax_nopriv_easymega_load_posts', array(__CLASS__, 'ajax_load_posts'));
			
		}

		static function get_theme_support($feature = null, $default = null)
		{
			$options = array(
				'mobile_mod'        => 0, // Break point when toggle mobile mod
				'disable_auto_css'  => 0, // Do not apply auto css
				'disable_css'       => 0, // Do not load plugin css
				'parent_level'      => 0, // Default parent Level
				'margin_top'        => 0,  // Content margin top
				'child_li'          => '',  // Use ul li for menu item children
				'ul_css'            => '',  // Css of child mega `ul.mega-content` element
				'li_css'            => '',  // Css of child mega `ul.mega-conten li.mega-content-li` element
			);

			$support = apply_filters('easymega_wp_get_theme_support_args', get_theme_support('easymega'));

			if (is_array($support) && ! empty($support)) {
				$sp = current($support);
				if (! $feature) {
					$sp = wp_parse_args(wp_parse_args($sp, $default), $options);
					return apply_filters('easymega_wp_get_theme_support', $sp, $feature, $sp);
				}

				if (is_array($sp)) {
					if (isset($sp[$feature])) {
						return apply_filters('easymega_wp_get_theme_support', $sp[$feature], $feature, $sp);
					} else {
						return apply_filters('easymega_wp_get_theme_support', false, $feature, $options);
					}
				}
			}

			if ($feature) {
				return apply_filters('easymega_wp_get_theme_support', false, $feature, $options);
			}
			return apply_filters('easymega_wp_get_theme_support', wp_parse_args($default, $options), $feature, $options);
		}

		/**
		 * Get a theme mod saved by EasyMega.
		 *
		 * Versions before 1.2.1 saved the mods with the generic "mega_" prefix, so
		 * fall back to the old name to keep the settings of existing sites.
		 */
		static function get_mod($name, $default = false)
		{
			return get_theme_mod('easymega_' . $name, get_theme_mod('mega_' . $name, $default));
		}

		/**
		 * Get a post/term meta saved by EasyMega.
		 *
		 * Versions before 1.2.1 saved the meta with the generic "_mega_" prefix, so
		 * fall back to the old key to keep the menus of existing sites.
		 */
		static function get_meta($type, $object_id, $name)
		{
			if ((int) $object_id <= 0) {
				return ''; // Menu items that are not saved yet have a negative ID.
			}
			$key = '_easymega_' . $name;
			if (! metadata_exists($type, $object_id, $key)) {
				$key = '_mega_' . $name;
			}
			return get_metadata($type, $object_id, $key, true);
		}

		static function get_pro_url()
		{
			return apply_filters('easymega_pro_url', 'https://www.famethemes.com/plugins/easymega-pro/');
		}

		function scripts()
		{
			$support = $this->get_theme_support();
			if (! isset($support['disable_css']) || ! $support['disable_css']) {
				$css_file = EASYMEGA_PATH . 'assets/css/style.css';
				if (file_exists($css_file)) {
					$v = filemtime($css_file);
					wp_enqueue_style('easymega', EASYMEGA_URL . 'assets/css/style.css', false, $v);
				}
			}
			$js_file = EASYMEGA_PATH . 'assets/js/easymega-wp.js';
			$v = filemtime($js_file);
			wp_enqueue_script('easymega', EASYMEGA_URL . 'assets/js/easymega-wp.js', array('jquery'), $v, true);

			$args = array(
				'ajax_url' => admin_url('admin-ajax.php'),
				'loading_icon' => apply_filters('easymega_wp_loading_icon', '<div class="mega-spinner"><div class="uil-squares-css" style="transform:scale(0.4);"><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div></div></div>'),
				'theme_support' => $support,
			);

			if (! $args['theme_support']['mobile_mod']) {
				$args['theme_support']['mobile_mod'] = absint(self::get_mod('mobile_break_points', 720));
			}

			if (! isset($args['theme_support']['disable_auto_css']) || ! $args['theme_support']['disable_auto_css']) {
				$args['theme_support']['disable_auto_css'] = absint(self::get_mod('disable_css', false));
			}

			if (isset($support['parent_level']) && $support['parent_level']) {
				$args['mega_parent_level'] = absint($support['parent_level']);
			} else {
				$args['mega_parent_level'] = absint(self::get_mod('parent_level'));
			}

			wp_localize_script('easymega', 'easymegaFrontend', apply_filters('easymega_wp_localize_script_args', $args));

			if ($support['margin_top']) {
				$margin_top = $support['margin_top'];
			} else {
				$margin_top = self::get_mod('content_margin_top');
			}

			$margin_top = floatval($margin_top);
			$css = '.easymega-wp-desktop #easymega-wp-page .easymega-wp .mega-item .mega-content li.mega-content-li { margin-top: ' . $margin_top . 'px; }';
			if (isset($support['ul_css']) && $support['ul_css']) {
				$css .= '.easymega-wp-desktop #easymega-wp-page .easymega-wp .mega-item .mega-content li.mega-content-li{ ' . $support['ul_css'] . ' }';
			}

			if (isset($support['li_css']) && $support['li_css']) {
				$css .= '.easymega-wp-desktop  .easymega-wp .mega-item .mega-content li.mega-content-li{ ' . $support['li_css'] . ' }';
			}

			if (isset($support['custom_css'])) {
				$css .= $support['custom_css'];
			}

			wp_add_inline_style('easymega', $css);
		}

		static function get_template($template)
		{
			$template_folders = array(
				get_stylesheet_directory() . '/', // Child theme
				get_stylesheet_directory() . '/templates/', // child theme
				get_template_directory() . '/', // Parent theme
				get_template_directory() . '/templates/', // Parent theme
				EASYMEGA_PATH . 'templates/', // Plugin
			);

			

			foreach ($template_folders as $folder) {
				$file = $folder . $template;
				if (file_exists($file)) {
					return apply_filters('easymega_get_nav_template', $file, $template);
				}
			}

			return apply_filters('easymega_get_nav_template', false, $template);
		}

		/**
		 * Mega menu data submitted by the Customizer for one setting, sanitized.
		 *
		 * The Customizer manager already verified the nonce and the capability of the
		 * current user before it exposes these values.
		 *
		 * @param string                    $setting_id e.g. nav_menu_item[12] or nav_menu[3].
		 * @param WP_Customize_Manager|null $manager
		 * @return array Only contains the keys that were submitted.
		 */
		static function get_customized_data($setting_id, $manager = null)
		{
			if (! $manager) {
				if (! is_customize_preview()) {
					return array();
				}
				$manager = $GLOBALS['wp_customize'];
			}
			$values = $manager->unsanitized_post_values();
			if (! isset($values[$setting_id]) || ! is_array($values[$setting_id])) {
				return array();
			}
			return EasyMega_Sanitize::item_data($values[$setting_id]);
		}

		static function is_mega_nav_active($nav_id)
		{
			$data = self::get_customized_data('nav_menu[' . $nav_id . ']');
			if (isset($data['mega_enable'])) {
				return $data['mega_enable'];
			}
			return self::get_meta('term', $nav_id, 'enable');
		}

		static function ajax_load_posts()
		{
			// Public, read-only endpoint used by the paging links of the menu on the front-end.
			// There is no nonce because it would expire on cached pages; it only returns
			// published posts and every argument is whitelisted and sanitized.
			$args = array(
				'post_type'      => isset($_REQUEST['post_type']) ? sanitize_key(wp_unslash($_REQUEST['post_type'])) : 'post', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'posts_per_page' => isset($_REQUEST['posts_per_page']) ? min(100, absint(wp_unslash($_REQUEST['posts_per_page']))) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'paged'          => isset($_REQUEST['paged']) ? absint(wp_unslash($_REQUEST['paged'])) : 1, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'orderby'        => isset($_REQUEST['orderby']) ? sanitize_key(wp_unslash($_REQUEST['orderby'])) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'order'          => isset($_REQUEST['order']) ? sanitize_key(wp_unslash($_REQUEST['order'])) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'post__in'       => isset($_REQUEST['post__in']) ? wp_parse_id_list(wp_unslash($_REQUEST['post__in'])) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- wp_parse_id_list() casts every value with absint().
				'post__not_in'   => isset($_REQUEST['post__not_in']) ? wp_parse_id_list(wp_unslash($_REQUEST['post__not_in'])) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- wp_parse_id_list() casts every value with absint().
				'taxonomy'       => isset($_REQUEST['taxonomy']) ? sanitize_key(wp_unslash($_REQUEST['taxonomy'])) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'terms'          => isset($_REQUEST['terms']) ? wp_parse_id_list(wp_unslash($_REQUEST['terms'])) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- wp_parse_id_list() casts every value with absint().
			);
			$content = EasyMega_Menu_Item::posts_content($args);
			wp_send_json_success($content);
			die();
		}
	}
}



function EasyMega__Init()
{
	if (! defined('EASYMEGA_PATH')) {
		define('EASYMEGA_URL', trailingslashit(plugins_url('', __FILE__)));
		define('EASYMEGA_PATH', trailingslashit(dirname(__FILE__)));
		$GLOBALS['EasyMega'] = new EasyMega();
	}
}
add_action('init', 'EasyMega__Init', 35);


function easymega__activation_redirect($plugin, $network_wide = false)
{
	if ($plugin !== plugin_basename(__FILE__) || $network_wide || ! is_admin() || wp_doing_ajax()) {
		return;
	}
	if ((defined('WP_CLI') && WP_CLI) || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	// Only when this plugin is activated alone from the Plugins screen, not in bulk.
	if (! isset($_GET['action']) || 'activate' !== $_GET['action']) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WordPress verified the activation nonce.
		return;
	}
	wp_safe_redirect(admin_url('options-general.php?page=easymega'));
	exit;
}
add_action('activated_plugin', 'easymega__activation_redirect', 10, 2);
