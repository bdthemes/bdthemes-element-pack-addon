<?php
namespace ElementPackAddon\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Thumb Gallery: the title and content of each slide.
 */
class WPML_ElementPack_Thumb_Gallery extends \ElementPack\Includes\WPML_Module_With_Items {

	/**
	 * @return string
	 */
	public function get_items_field() {
		return 'gallery';
	}

	/**
	 * @return array
	 */
	public function get_fields() {
		return array(
			'image_title',
			'image_text',
		);
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_title( $field ) {
		switch ( $field ) {
			case 'image_title':
				return esc_html__( 'Thumb Gallery: Title', 'bdthemes-element-pack' );

			case 'image_text':
				return esc_html__( 'Thumb Gallery: Content', 'bdthemes-element-pack' );

			default:
				return '';
		}
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_editor_type( $field ) {
		switch ( $field ) {
			case 'image_title':
				return 'LINE';

			case 'image_text':
				return 'AREA';

			default:
				return '';
		}
	}
}
