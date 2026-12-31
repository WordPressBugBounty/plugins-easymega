<?php

if (! defined('ABSPATH')) exit; // Exit if accessed directly

class EasyMega_Menu_Item
{
	public $item;
	public $mega_menu_settings;
	public $mega_menu_post;
	function __construct($menu_item)
	{
		$this->item = $menu_item;
		
		$this->setup_settings();
		$this->setup_post_query();
	}

	public function render()
	{
		$html = $this->render_mega_content();
		return $html;
	}

	function setup_settings()
	{
		$default = array(
			'enable'            => '',
			'menu_type'         => '',
			'layout'            => '',
			'content_layout'    => '',
			'column_heading'    => 'hide_on_mobile',
			'content_width'     => '',
			'content_position'  => 'left',
			'bg_color'          => '',
		);
		$this->mega_menu_settings = wp_parse_args($this->item->mega_menu_settings, $default);
	}

	function setup_post_query()
	{
		$default = array(
			'post_type'         => '',
			'tax'               => '',
			'cat'               => '',
			'terms'             => '',
			'columns'           => 3,
			'tabs_layout'       => 'left',
			'show_when'         => 'hover',
			'post__in'          => '',
			'post__not_in'      => '',
			'posts_per_page'    => '',
			'orderby'           => '',
			'order'             => '',
			'show_all_link'     => '',
			'all_item_text'     => esc_html__('All', 'easymega'),
			'all_item_link'     => '',
		);
		$this->mega_menu_post = wp_parse_args($this->item->mega_menu_post, $default);
		if (! $this->mega_menu_post['columns']) {
			$this->mega_menu_post['columns'] = 3;
		}
	}

	function col_settings($col_settings)
	{
		$default = array(
			'col' => 4,
			'heading' => '',
		);
		return wp_parse_args($col_settings, $default);
	}

	

	function setup_menu_item($menu_item)
	{

		if ($menu_item['type'] == 'custom' && $menu_item['menu_item_id'] == 'home') {
			if (! $menu_item['title']) {
				$menu_item['title'] = esc_html__('Home', 'easymega');
			}
			$menu_item['url'] = home_url('/');
		} elseif ($menu_item['type'] == 'custom') {

			if (! $menu_item['title']) {
				$menu_item['title'] = esc_html__('Untitled', 'easymega');
			}
			if (! $menu_item['url']) {
				$menu_item['url'] = '#';
			}
		} else {

			if ($menu_item['type'] && $menu_item['object_id']) {

				if ($menu_item['type'] == 'taxonomy') {
					$term = get_term($menu_item['object_id'], $menu_item['object']);
					if ($term && ! is_wp_error($term)) {
						$menu_item['url'] = get_term_link($term);
						if (! $menu_item['title']) {
							$menu_item['title'] = $term->name;
						}
					}
				} elseif ($menu_item['type'] == 'post_type') {
					$p = get_post($menu_item['object_id']);
					if ($p) {
						$menu_item['url'] = get_permalink($p);
						if (! $menu_item['title']) {
							$menu_item['title'] = get_the_title($p);
						}
					}
				}
			}
		}

		return $menu_item;
	}

	function render_menu_item($item)
	{
		$item = wp_parse_args(
			$item,
			array(
				'attr_title'        => '',
				'classes'           => '',
				'description'       => '',
				'item_type_label'   => '',
				'menu_item_id'      => '',
				'object'            => '',
				'object_id'         => '',
				'status'            => '',
				'target'            => '',
				'title'             => '',
				'type'              => '',
				'url'               => '',
				'xfn'               => '',
			)
		);

		$item = $this->setup_menu_item($item);

		if (! $item['url']) {
			return false;
		}

		$html = '<a href="' . esc_url($item['url']) . '"';
		if ($item['classes']) {
			$html .= ' class="' . esc_attr($item['classes']) . '" ';
		}

		if ($item['target']) {
			$html .= ' target="' . esc_attr($item['target']) . '" ';
		}

		$html .= '>';
		$html .= wp_kses_post(balanceTags($item['title'], true));
		$html .= '</a>';

		return $html;
	}

	function render_mega_content()
	{
		if ($this->mega_menu_settings['menu_type'] == 'layout') {
			return $this->render_builder_layout();
		} else {
			return $this->render_post();
		}
	}

	function render_builder_layout()
	{

		$html = false;

		if (! empty($this->item->mega_menu_layout)) {
			$child_li = EasyMega::get_theme_support('child_li');
			$tag = 'div';
			$tag_child = 'div';
			if ($child_li) {
				$tag = 'ul';
				$tag_child = 'li';
			}
			foreach ($this->item->mega_menu_layout as $row_index => $row) {
				if (! empty($row)) {
					$html .= '<div class="mega-container rc-' . esc_attr($this->mega_menu_settings['column_heading']) . '">';
					$html .= '<div class="mega-row">';

					foreach ($row as $col_index => $col) {
						$col['settings'] = $this->col_settings(isset($col['settings']) ? $col['settings'] : array());
						$col_classes = array();
						$col_classes[] = 'mega-col';
						$col_classes[] = 'col-' . $col['settings']['col'];

						$html .= '<div class="' . esc_attr(join(' ', $col_classes)) . '">';

						if ($col['settings']['heading']) {
							$html .= '<div class="column-heading">' . wp_kses_post(balanceTags($col['settings']['heading'])) . '</div>';
						}

						$html .= '<' . $tag . ' class="mega-items">';
						$items = isset($col['items']) && is_array($col['items']) ? $col['items'] : array();
						foreach ($items as $item) {
							$item = wp_parse_args(
								$item,
								array(
									'_item_type' => '',
								)
							);
							
							if ($item['_item_type'] == 'menu_item') {
								$item_menu = $this->render_menu_item($item);
								if ($item_menu) {
									$html .= '<' . $tag_child . ' class="mega-element mega-menu-item">' . $item_menu . '</' . $tag_child . '>';
								}
							}
						}
						$html .= '</' . $tag . '>';

						$html .= '</div>';
					}

					$html .= '</div>';
					$html .= '</div>';
				}
			}
		}

		if ($html) {
			$html = '<div class="mega-builder-container">' . $html . '</div>';
		}

		return $html;
	}

	/**
	 * @param array $data See get_post_query_args().
	 */
	static function posts_content($data)
	{
		$query_args = self::get_post_query_args($data);
		if (! $query_args['posts_per_page']) {
			$query_args['posts_per_page'] = get_option('posts_per_page');
		}
		$query_args = array_filter($query_args);

		$query_args['ignore_sticky_posts'] = true;
		$query_args['post_status'] = 'publish';

		$query = new WP_Query($query_args);
		$post_type = $query->get('post_type');
		if (is_array($post_type)) {
			$post_type = current($post_type);
		}

		if (in_array($post_type, array('product', 'product_variation'))) {
			$post_type = 'product';
		}

		$content = null;
		if ($query->have_posts()) {
			ob_start();
			$file = EasyMega::get_template('nav-' . $post_type . '.php');
			if (! $file) {
				$file = EasyMega::get_template('nav-post.php');
			}

			$file = apply_filters('easymega_nav_post_tpl', $file, $post_type);
			if (is_file($file)) {
				include $file;
			}

			$paging_file = EasyMega::get_template('paging.php');
			if ($paging_file) {
				include $paging_file;
			}

			$content = ob_get_clean();
		}

		wp_reset_postdata();

		return $content;
	}

	/**
	 * Build sanitized WP_Query args from the content grid settings or a request.
	 *
	 * @param array $data post_type, posts_per_page, paged, orderby, order, post__in,
	 *                    post__not_in, taxonomy and terms. Other keys are ignored.
	 * @return array
	 */
	static function get_post_query_args($data)
	{
		$data = wp_parse_args(
			$data,
			array(
				'post_type'      => 'post',
				'posts_per_page' => '',
				'paged'          => '',
				'orderby'        => '',
				'order'          => '',
				'post__in'       => '',
				'post__not_in'   => '',
				'taxonomy'       => '',
				'terms'          => array(),
			)
		);

		$args = array(
			'post_type'      => is_string($data['post_type']) ? sanitize_key($data['post_type']) : '',
			'posts_per_page' => max(-1, (int) $data['posts_per_page']),
			'paged'          => absint($data['paged']),
		);

		$post_types = get_post_types(array('public' => true));
		if (! isset($post_types[$args['post_type']])) {
			$args['post_type'] = 'post';
		}
		// Never list private posts, not even to logged-in users who can read them.
		$args['post_status'] = 'attachment' === $args['post_type'] ? 'inherit' : 'publish';

		if (in_array($data['orderby'], array('title', 'date', 'rand', 'comment_count', 'post__in'), true)) {
			$args['orderby'] = $data['orderby'];
		}

		$order = is_string($data['order']) ? strtoupper($data['order']) : '';
		if (in_array($order, array('ASC', 'DESC'), true)) {
			$args['order'] = $order;
		}

		foreach (array('post__in', 'post__not_in') as $key) {
			$ids = array_values(array_filter(wp_parse_id_list($data[$key])));
			if ($ids) {
				$args[$key] = $ids; // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
			}
		}

		$taxonomy = is_string($data['taxonomy']) ? sanitize_key($data['taxonomy']) : '';
		$taxonomy_object = $taxonomy ? get_taxonomy($taxonomy) : false;
		if ($taxonomy_object && $taxonomy_object->public) {
			$terms = array_values(array_filter(wp_parse_id_list($data['terms'])));
			if ($terms) {
				$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => $taxonomy,
						'field'    => 'term_id',
						'terms'    => $terms,
					),
				);
			}
		}

		return $args;
	}

	function render_post()
	{
		$html = '';
		if (empty($this->mega_menu_post['terms'])) {
			$this->mega_menu_post['terms'] = array();
		}

		if (! is_array($this->mega_menu_post['terms']) && $this->mega_menu_post['terms']) {
			$this->mega_menu_post['terms'] = explode(',', $this->mega_menu_post['terms']);
		}

		$query_args = array(
			'post_type'      => $this->mega_menu_post['post_type'],
			'posts_per_page' => $this->mega_menu_post['posts_per_page'] ? $this->mega_menu_post['posts_per_page'] : $this->mega_menu_post['columns'],
			'orderby'        => $this->mega_menu_post['orderby'],
			'order'          => $this->mega_menu_post['order'],
			'post__in'       => $this->mega_menu_post['post__in'],
			'post__not_in'   => $this->mega_menu_post['post__not_in'],
		);
		$query_args = array_filter($query_args);

		$categories = false;
		// Check if is array of object
		if (isset($this->mega_menu_post['terms'][0]) && $this->mega_menu_post['terms'][0] instanceof WP_Term) {
			$categories = $this->mega_menu_post['terms'];
		}
		if (! $categories) {
			$this->mega_menu_post['terms'] = array_map('absint', $this->mega_menu_post['terms']);
			$this->mega_menu_post['terms'] = array_filter($this->mega_menu_post['terms']);
			if (! empty($this->mega_menu_post['terms'])) {
				$categories = get_terms(
					array(
						'taxonomy' => $this->mega_menu_post['tax'],
						'include' => $this->mega_menu_post['terms'],
						'hide_empty' => false,
						'orderby' => 'include',
					)
				);
				if (is_wp_error($categories)) {
					$categories = false;
				}
			}
		}

		if ($categories) {

			$all_link = '';
			$all_terms = null;
			$all_content = null;

			// Show all tabs
			if (count($categories) > 1 && $this->mega_menu_post['show_all_link'] && $this->mega_menu_post['show_all_link'] != 'no') {

				$all_terms = wp_list_pluck($categories, 'term_id');

				$tax = array(
					'taxonomy' => $this->mega_menu_post['tax'],
					'terms'    => $all_terms,
				);

				$text = $this->mega_menu_post['all_item_text'];
				$link = $this->mega_menu_post['all_item_link'];
				if (! $text) {
					$text = esc_html__('All', 'easymega');
				}
				if (! $link) {
					$link = '#';
				}

				$all_link = '<div class="li" data-id="' . esc_attr(join('-', $all_terms)) . '" data-query="' . esc_attr(wp_json_encode(array_merge($query_args, $tax))) . '"><a href="' . esc_url($link) . '">' . wp_kses_post($text) . '</a><span class="arrow"><span class="arrow-inner"></span></span></div>';

				$content = $this->posts_content(array_merge($query_args, $tax));
				if ($content) {
					$all_content .= '<div data-id="' . esc_attr(join('-', $all_terms)) . '"  data-col="' . esc_attr($this->mega_menu_post['columns']) . '" class="nav-posts-tab">';
					$all_content .= $content;
					$all_content .= '</div>';
				}
			} // end show all

			$html .= '<div data-show-when="' . esc_attr($this->mega_menu_post['show_when']) . '" class="mega-tab-posts tabs-' . esc_attr($this->mega_menu_post['tabs_layout']) . '">';

			if ($this->mega_menu_post['tabs_layout'] != 'no-tabs') {

				if ($this->mega_menu_post['tabs_layout'] != 'right') {
					$this->mega_menu_post['tabs_layout'] = 'left';
				}
				$tab_contents = '';
				$html .= '<div class="mega-tab-post-nav ul">';

				if ($all_link && $this->mega_menu_post['show_all_link'] == 'top') {
					$html .= $all_link;
					$tab_contents .= $all_content;
				}

				foreach ($categories as $cat) {
					$link = get_term_link($cat);

					$tax = array(
						'taxonomy' => $this->mega_menu_post['tax'],
						'terms'    => array($cat->term_id),
					);

					$html .= '<div class="li" data-id="' . esc_attr($cat->term_id) . '" data-query="' . esc_attr(wp_json_encode(array_merge($query_args, $tax))) . '"><a href="' . esc_url($link) . '">' . esc_html($cat->name) . '</a><span class="arrow"><span class="arrow-inner"></span></span></div>';

					$content = $this->posts_content(array_merge($query_args, $tax));
					if ($content) {
						$tab_contents .= '<div data-id="' . esc_attr($cat->term_id) . '" data-col="' . esc_attr($this->mega_menu_post['columns']) . '" class="nav-posts-tab">';
						$tab_contents .= $content;
						$tab_contents .= '</div>';
					}
				}

				if ($all_link && $this->mega_menu_post['show_all_link'] == 'bottom') {
					$html .= $all_link;
					$tab_contents .= $all_content;
				}

				$html .= '</div>'; // end UL

				$html .= '<div class="mega-tab-post-cont">';
				$html .= $tab_contents;
				$html .= '</div>';
			} else {

				$query_args['taxonomy'] = $this->mega_menu_post['tax'];
				$query_args['terms'] = wp_list_pluck($categories, 'term_id');

				$html .= '<div class="mega-tab-post-cont" data-query="' . esc_attr(wp_json_encode($query_args)) . '">';

				$content = $this->posts_content($query_args);
				if ($content) {
					$html .= '<div data-col="' . esc_attr($this->mega_menu_post['columns']) . '" class="nav-posts-tab">';
					$html .= $content;
					$html .= '</div>';
				}

				$html .= '</div>';
			}

			$html .= '</div>';
		} else { // No tax, terms chosen
			$html .= '<div data-show-when="' . esc_attr($this->mega_menu_post['show_when']) . '" class="mega-tab-posts tabs-' . esc_attr($this->mega_menu_post['tabs_layout']) . '">';

			$html .= '<div class="mega-tab-post-cont" data-query="' . esc_attr(wp_json_encode($query_args)) . '">';

			$content = $this->posts_content($query_args);
			if ($content) {
				$html .= '<div data-col="' . esc_attr($this->mega_menu_post['columns']) . '" class="nav-posts-tab">';
				$html .= $content;
				$html .= '</div>';
			}

			$html .= '</div>';

			$html .= '</div>';
		}

		if ($html) {
			$html  = '<div class="mega-posts-wrapper">' . $html . '</div>';
		}

		return $html;
	}
}
