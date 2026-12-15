<?php

namespace ElementPackAddon\Includes;

use Elementor\Plugin;
use ElementPack\Includes\Builder\Builder_Template_Helper;
use ElementPack\Includes\Builder\Meta;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Panel visibility of the "Element Pack (Single)" widgets: Post Title, Post Content,
 * Post Info, Post Comments and Post Featured Image.
 */
trait Single_Template_Widget {

	/**
	 * Show the widget while editing a post, an Elementor library template, or any
	 * Theme Builder Single template (post, page, product or custom post type).
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		return in_array( get_post_type(), [ 'elementor_library', 'post' ], true ) || $this->is_editing_single_template();
	}

	/**
	 * Whether the document open in the editor is a Theme Builder Single template.
	 *
	 * Pro swaps the global post for a sample of the template's post type before
	 * Elementor asks for the widget list (or keeps the template when the site has no
	 * such post), so the global post cannot tell. The editor's own post ID can.
	 *
	 * @return bool
	 */
	private function is_editing_single_template() {
		$template_id = (int) Plugin::$instance->editor->get_post_id();

		if ( ! $template_id || Meta::POST_TYPE !== get_post_type( $template_id ) ) {
			return false;
		}

		$type = explode( Builder_Template_Helper::separator(), (string) get_post_meta( $template_id, Meta::TEMPLATE_TYPE, true ) );

		return isset( $type[1] ) && 'single' === $type[1];
	}
}
