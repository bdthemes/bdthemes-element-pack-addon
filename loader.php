<?php

namespace ElementPackAddon;

use Elementor\Plugin;
use ElementPackAddon\Includes\Wpml;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Element Pack Addon bootstrap.
 *
 * Module loading itself is done by Element Pack Pro's Manager: our modules are
 * registered on its filters (see bdthemes-element-pack-addon.php) and Pro
 * resolves their classes/assets from this plugin. What is left for us:
 *   - the PSR-ish autoloader for the ElementPackAddon namespace
 *   - vendor scripts that only our widgets use
 *   - the editor/preview bundles (ep-addon-styles / ep-addon-scripts)
 *   - the Elementor categories our widgets are filed under
 *   - WPML translatable nodes
 */
class Loader {

	/** @var Loader|null */
	private static $_instance = null;

	/**
	 * Widgets that print text other people wrote, through another plugin's
	 * templates: comments, reviews, forum topics and replies, member, group and
	 * donor names, donor comments, and form values echoed back from the request,
	 * and the profile, checkout, donation and receipt screens that print a
	 * customer's or donor's own saved details.
	 * See escape_user_text_shortcodes().
	 */
	const USER_TEXT_WIDGETS = [
		'bdt-post-comments',
		'bdt-edd-product-reviews',
		'bdt-edd-product-review-carousel',
		'bdt-easy-digital-profile-editor',
		'bdt-edd-checkout',
		'bdt-bbpress-forum-form',
		'bdt-bbpress-forum-index',
		'bdt-bbpress-reply-form',
		'bdt-bbpress-single-forum',
		'bdt-bbpress-single-reply',
		'bdt-bbpress-single-tag',
		'bdt-bbpress-single-topic',
		'bdt-bbpress-single-view',
		'bdt-bbpress-topic-form',
		'bdt-bbpress-topic-index',
		'bdt-bbpress-topic-tags',
		'bdt-buddypress-friends',
		'bdt-buddypress-group',
		'bdt-buddypress-member',
		'bdt-give-donor-wall',
		'bdt-give-profile-editor',
		'bdt-give-form',
		'bdt-give-receipt',
		'bdt-give-donation-history',
		'bdt-charitable-donors',
		'bdt-charitable-profile',
		'bdt-charitable-donation-form',
		'bdt-charitable-donations',
	];

	public static function instance() {
		if ( null === self::$_instance ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	private function __construct() {
		spl_autoload_register( [ $this, 'autoload' ] );

		require_once BDTEPA_INC_PATH . 'class-wpml.php';
		// After Pro has loaded: only defines the Pro helpers an older Pro lacks.
		require_once BDTEPA_INC_PATH . 'security-helpers.php';

		add_action( 'wp_enqueue_scripts', [ $this, 'register_vendor_scripts' ], 99999 );
		// Priority 9: Pro enqueues ep-styles at 10, and our stylesheet has to come
		// BEFORE it. In the optimized bundle (and in Pro before the move) our
		// widgets' CSS sat in the middle of Pro's list, so where selectors are
		// shared (post-grid-tab / static-grid-tab both style `.gridtab`) Pro's
		// later rules won. Loading ours first keeps that cascade in the editor.
		add_action( 'wp_enqueue_scripts', [ $this, 'register_bundles' ], 9 );
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] );
		add_action( 'elementor/init', [ $this, 'init_wpml' ] );
		add_filter( 'elementor/widget/render_content', [ $this, 'escape_user_text_shortcodes' ], 10, 2 );
	}

	/**
	 * Escape the square brackets in the output of USER_TEXT_WIDGETS.
	 *
	 * Elementor output is part of the_content, and core runs do_shortcode() on it
	 * afterwards. A [shortcode] in an approved comment, a review, a forum post, a
	 * member name or a customer's saved profile would run there, although the
	 * plugin that owns the text never runs shortcodes in it on its own pages. This
	 * filter sees every skin's output.
	 *
	 * @param string                 $content Rendered widget HTML.
	 * @param \Elementor\Widget_Base $widget  The widget.
	 * @return string
	 */
	public function escape_user_text_shortcodes( $content, $widget ) {
		if ( is_object( $widget ) && method_exists( $widget, 'get_name' ) && in_array( $widget->get_name(), self::USER_TEXT_WIDGETS, true ) ) {
			$content = element_pack_escape_shortcode_brackets_in_html( $content );
		}

		return $content;
	}

	/**
	 * ElementPackAddon\Modules\PostGrid\Widgets\Post_Grid -> modules/post-grid/widgets/post-grid.php
	 * Same mapping Element Pack Pro uses for its own namespace.
	 */
	public function autoload( $class ) {
		if ( 0 !== strpos( $class, __NAMESPACE__ . '\\' ) ) {
			return;
		}

		$filename = strtolower(
			preg_replace(
				[ '/^' . __NAMESPACE__ . '\\\/', '/([a-z])([A-Z0-9])/', '/_/', '/\\\/' ],
				[ '', '$1-$2', '-', DIRECTORY_SEPARATOR ],
				$class
			)
		);

		$filename = BDTEPA_PATH . $filename . '.php';

		if ( is_readable( $filename ) ) {
			include $filename;
		}
	}

	private function is_edit_or_preview() {
		$elementor = Plugin::$instance;

		return $elementor->preview->is_preview_mode() || $elementor->editor->is_edit_mode();
	}

	/**
	 * Third-party libraries our widgets depend on. Handles shared with Pro widgets
	 * are registered from Pro's vendor dir only when Pro did not already register
	 * them (Pro gates those on its own remaining widgets).
	 */
	public function register_vendor_scripts() {
		$ep_vendor = BDTEP_ASSETS_URL . 'vendor/js/';
		$vendor    = BDTEPA_ASSETS_URL . 'vendor/js/';

		$shared = [
			// handle => [ widgets that need it, file in Pro's vendor dir, deps, version ]
			'gridtab'  => [ [ 'post-grid-tab' ], 'gridtab.min.js', [ 'jquery' ], '2.1.1' ],
			'recliner' => [ [ 'post-grid-tab' ], 'recliner.min.js', [ 'jquery' ], '0.2.2' ],
			'tilt'     => [ [ 'post-gallery' ], 'vanilla-tilt.min.js', [ 'jquery' ], BDTEP_VER ],
			'chart'    => [ [ 'crypto-currency-chart', 'crypto-currency-chart-carousel' ], 'chart.min.js', [ 'jquery' ], '3.9.1' ],
			'popper'   => [ [ 'member' ], 'popper.min.js', [ 'jquery' ], BDTEP_VER ],
			'tippyjs'  => [ [ 'member' ], 'tippy.all.min.js', [ 'jquery' ], BDTEP_VER ],
		];

		foreach ( $shared as $handle => $spec ) {
			list( $widgets, $file, $deps, $version ) = $spec;
			if ( wp_script_is( $handle, 'registered' ) || ! $this->any_widget_enabled( $widgets ) ) {
				continue;
			}
			wp_register_script( $handle, $ep_vendor . $file, $deps, $version, true );
		}

		if ( $this->any_widget_enabled( [ 'edd-login', 'edd-register' ] ) && ! wp_script_is( 'recaptcha', 'registered' ) ) {
			wp_register_script( 'recaptcha', 'https://www.google.com/recaptcha/api.js', [ 'jquery' ], BDTEP_VER, true );
		}

		$own = [
			'darkmode'   => [ [ 'dark-mode' ], 'darkmode.min.js', '1.1.1' ],
			'timeline'   => [ [ 'timeline' ], 'timeline.min.js', BDTEPA_VER ],
			'slinky'     => [ [ 'slinky-vertical-menu' ], 'slinky.min.js', '4.2.1' ],
			'honeycombs' => [ [ 'honeycombs' ], 'jquery.honeycombs.min.js', '0.0.1' ],
		];

		foreach ( $own as $handle => $spec ) {
			list( $widgets, $file, $version ) = $spec;
			if ( $this->any_widget_enabled( $widgets ) ) {
				wp_register_script( $handle, $vendor . $file, [ 'jquery' ], $version, true );
			}
		}
	}

	private function any_widget_enabled( array $widgets ) {
		foreach ( $widgets as $widget ) {
			if ( element_pack_is_widget_enabled( $widget ) || element_pack_is_third_party_enabled( $widget ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * In the editor/preview Pro loads one bundle (ep-styles / ep-scripts) instead
	 * of per-widget files; our widgets return ep-addon-styles / ep-addon-scripts
	 * there, which are the same kind of bundle built from this plugin's modules.
	 */
	public function register_bundles() {
		// Same deps as Pro's per-widget styles; must NOT depend on ep-styles (see the hook priority note).
		wp_register_style( 'ep-addon-styles', BDTEPA_ASSETS_URL . 'css/ep-addon-styles.css', [ 'bdt-uikit', 'ep-helper' ], BDTEPA_VER );
		// The module scripts call Pro's helper globals (epSafeSwiperSettings, debounce, ...).
		// ep-scripts loads them too, but say so: Pro registers every ep-<module> handle
		// with the same dependency.
		wp_register_script( 'ep-addon-scripts', BDTEPA_ASSETS_URL . 'js/ep-addon-scripts.min.js', [ 'jquery', 'bdt-uikit', 'element-pack-helper', 'ep-scripts' ], BDTEPA_VER, true );

		if ( $this->is_edit_or_preview() ) {
			wp_enqueue_style( 'ep-addon-styles' );
			wp_enqueue_script( 'ep-addon-scripts' );
		}
	}

	public function register_categories( $elements_manager ) {
		$elements_manager->add_category( BDTEP_SLUG . '-bbpress', [ 'title' => 'BbPress', 'icon' => 'eicon-search' ] );
		// The crypto widgets file themselves under this category.
		$elements_manager->add_category( 'crypto-currency', [ 'title' => esc_html__( 'Crypto Currency', 'bdthemes-element-pack' ), 'icon' => 'font' ] );
	}

	public function init_wpml() {
		( new Wpml() )->init();
	}
}
