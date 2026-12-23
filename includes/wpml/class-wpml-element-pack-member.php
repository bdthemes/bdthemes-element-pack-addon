<?php
namespace ElementPackAddon\Includes;


if (!defined('ABSPATH')) exit; // Exit if accessed directly
/**
 * Class WPML_Jet_Elements_Team_Member
 */
class WPML_ElementPack_Team_Member extends \ElementPack\Includes\WPML_Module_With_Items {

	/**
	 * @return string
	 */
	public function get_items_field() {
		return 'social_link_list';
	}

	/**
	 * @return array
	 */
	public function get_fields() {
		return array(
			'social_link_title',
			'social_icon_link' => array( 'url' ),
		);
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_title($field) {
		switch ($field) {
			case 'social_link_title':
				return esc_html__('Social Label', 'bdthemes-element-pack');

			case 'social_icon_link':
				return esc_html__('Social URL', 'bdthemes-element-pack');

			default:
				return '';
		}
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_editor_type($field) {
		switch ($field) {
			case 'social_link_title':
				return 'LINE';

			case 'social_icon_link':
				return 'LINK';

			default:
				return '';
		}
	}
}
