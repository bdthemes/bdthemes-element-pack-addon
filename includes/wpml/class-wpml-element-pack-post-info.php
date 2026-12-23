<?php
namespace ElementPackAddon\Includes;

/**
 * Class WPML_ElementPack_Accordion
 */
if (!defined('ABSPATH')) exit; // Exit if accessed directly
class WPML_ElementPack_Post_Info extends \ElementPack\Includes\WPML_Module_With_Items {

	/**
	 * @return string
	 */
	public function get_items_field() {
		return 'icon_list';
	}

	/**
	 * @return array
	 */
	public function get_fields() {
		return array(
			'custom_text',
			'custom_url' => ['url'],
			'text_prefix',
			'string_no_comments',
			'string_one_comment',
			'string_comments',
		);
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_title( $field ) {
		switch( $field ) {

			case 'custom_text':
				return esc_html__( 'Custom Text', 'bdthemes-element-pack' );

			case 'custom_url':
				return esc_html__( 'Custom URL', 'bdthemes-element-pack' );

			case 'text_prefix':
				return esc_html__( 'Before Text', 'bdthemes-element-pack' );

			case 'string_no_comments':
				return esc_html__( 'No Comments', 'bdthemes-element-pack' );

			case 'string_one_comment':
				return esc_html__( 'One Comment', 'bdthemes-element-pack' );

			case 'string_comments':
				return esc_html__( 'Comments', 'bdthemes-element-pack' );

			default:
				return '';
		}
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_editor_type( $field ) {
		switch( $field ) {
			case 'custom_text':
				return 'LINE';

			case 'custom_url':
				return 'LINK';

			case 'text_prefix':
			case 'string_no_comments':
			case 'string_one_comment':
			case 'string_comments':
				return 'LINE';

			default:
				return '';
		}
	}

}
