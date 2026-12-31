<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Sanitize the mega menu data submitted by the Customizer.
 */
class EasyMega_Sanitize
{
	/**
	 * @param array $data Raw value of a nav_menu_item[] or nav_menu[] Customizer setting.
	 * @return array Only the EasyMega keys that exist in $data.
	 */
	static function item_data($data)
	{
		$clean = array();
		if (isset($data['mega_enable'])) {
			$clean['mega_enable'] = empty($data['mega_enable']) ? 0 : 1;
		}
		if (isset($data['mega_menu_settings'])) {
			$clean['mega_menu_settings'] = self::settings($data['mega_menu_settings']);
		}
		if (isset($data['mega_menu_post'])) {
			$clean['mega_menu_post'] = self::post($data['mega_menu_post']);
		}
		if (isset($data['mega_menu_layout'])) {
			$clean['mega_menu_layout'] = self::layout($data['mega_menu_layout']);
		}
		return $clean;
	}

	/** Return $value when it is one of $choices, otherwise the first choice. */
	static function choice($value, $choices)
	{
		return is_scalar($value) && in_array((string) $value, $choices, true) ? (string) $value : $choices[0];
	}

	static function text($data, $key)
	{
		return isset($data[$key]) && is_scalar($data[$key]) ? sanitize_text_field($data[$key]) : '';
	}

	static function settings($data)
	{
		$data = is_array($data) ? $data : array();
		$clean = array(
			'enable'           => empty($data['enable']) ? '' : 1,
			'menu_type'        => self::choice(self::text($data, 'menu_type'), array('layout', 'post')),
			'layout'           => self::choice(self::text($data, 'layout'), array('boxed', 'full')),
			'content_layout'   => self::choice(self::text($data, 'content_layout'), array('boxed', 'full')),
			'column_heading'   => self::choice(self::text($data, 'column_heading'), array('hide_on_mobile', 'always_show')),
			'content_width'    => self::text($data, 'content_width'),
			'content_position' => self::choice(self::text($data, 'content_position'), array('left', 'right', 'center')),
		);
		
		return $clean;
	}

	static function post($data)
	{
		$data = is_array($data) ? $data : array();
		$terms = array();
		if (isset($data['terms']) && is_array($data['terms'])) {
			foreach ($data['terms'] as $term) {
				// The Customizer may send back the term objects it loaded.
				$terms[] = is_array($term) && isset($term['term_id']) ? $term['term_id'] : $term;
			}
			$terms = array_values(array_filter(array_map('absint', array_filter($terms, 'is_scalar'))));
		}
		$number = self::text($data, 'posts_per_page');
		return array(
			'post_type'      => sanitize_key(self::text($data, 'post_type')),
			'tax'            => sanitize_key(self::text($data, 'tax')),
			'terms'          => $terms,
			'columns'        => absint(self::text($data, 'columns')) ? absint(self::text($data, 'columns')) : '',
			'tabs_layout'    => self::choice(self::text($data, 'tabs_layout'), array('left', 'right', 'no-tabs')),
			'show_when'      => self::choice(self::text($data, 'show_when'), array('hover', 'click')),
			'post__in'       => implode(',', array_filter(wp_parse_id_list(self::text($data, 'post__in')))),
			'post__not_in'   => implode(',', array_filter(wp_parse_id_list(self::text($data, 'post__not_in')))),
			'posts_per_page' => '' === $number ? '' : max(-1, (int) $number),
			'orderby'        => self::choice(self::text($data, 'orderby'), array('', 'title', 'date', 'rand', 'comment_count', 'post__in')),
			'order'          => self::choice(self::text($data, 'order'), array('', 'asc', 'desc')),
			'show_all_link'  => self::choice(self::text($data, 'show_all_link'), array('no', 'top', 'bottom')),
			'all_item_text'  => self::text($data, 'all_item_text'),
			'all_item_link'  => isset($data['all_item_link']) ? esc_url_raw(self::text($data, 'all_item_link')) : '',
		);
	}

	static function layout($rows)
	{
		$clean = array();
		if (! is_array($rows)) {
			return $clean;
		}
		foreach (array_values($rows) as $row_index => $cols) {
			$clean[$row_index] = array();
			if (! is_array($cols)) {
				continue;
			}
			foreach ($cols as $col) {
				if (! is_array($col)) {
					continue;
				}
				$settings = isset($col['settings']) && is_array($col['settings']) ? $col['settings'] : array();
				$items = array();
				if (isset($col['items']) && is_array($col['items'])) {
					foreach ($col['items'] as $item) {
						$item = self::layout_item($item);
						if ($item) {
							$items[] = $item;
						}
					}
				}
				$clean[$row_index][] = array(
					'settings' => array(
						'col'     => isset($settings['col']) ? min(12, max(1, absint($settings['col']))) : 4,
						'heading' => isset($settings['heading']) && is_scalar($settings['heading']) ? wp_kses_post($settings['heading']) : '',
					),
					'items'    => $items,
				);
			}
		}
		return $clean;
	}

	static function layout_item($item)
	{
		$type = is_array($item) && isset($item['_item_type']) ? $item['_item_type'] : '';
		
		if ('menu_item' !== $type) {
			return false;
		}
		$clean = array('_item_type' => 'menu_item');
		foreach (array('item_type', 'item_type_label', 'menu_item_id', 'object', 'object_id', 'status', 'target', 'type', 'xfn', 'classes') as $key) {
			$clean[$key] = self::text($item, $key);
		}
		foreach (array('title', 'original_title', 'attr_title', 'description') as $key) {
			$clean[$key] = isset($item[$key]) && is_scalar($item[$key]) ? wp_kses_post($item[$key]) : '';
		}
		$clean['url'] = isset($item['url']) && is_scalar($item['url']) ? esc_url_raw($item['url']) : '';
		return $clean;
	}
	
}
