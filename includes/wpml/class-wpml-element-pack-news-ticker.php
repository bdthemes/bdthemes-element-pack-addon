<?php
namespace ElementPackAddon\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * News Ticker: the items of the Custom Content source.
 */
class WPML_ElementPack_News_Ticker extends \ElementPack\Includes\WPML_Module_With_Items {

	/**
	 * @return string
	 */
	public function get_items_field() {
		return 'news_ticker_content_list';
	}

	/**
	 * @return array
	 */
	public function get_fields() {
		return array(
			'news_ticker_title',
			'news_ticker_link' => array( 'url' ),
		);
	}

	/**
	 * @param string $field
	 * @return string
	 */
	protected function get_title( $field ) {
		switch ( $field ) {
			case 'news_ticker_title':
				return esc_html__( 'News Ticker: Title', 'bdthemes-element-pack' );

			case 'news_ticker_link':
				return esc_html__( 'News Ticker: Link', 'bdthemes-element-pack' );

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
			case 'news_ticker_title':
				return 'AREA';

			case 'news_ticker_link':
				return 'LINK';

			default:
				return '';
		}
	}
}
