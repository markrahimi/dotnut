<?php
/**
 * Base widget: builds Elementor controls from a section schema and renders the section template.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

/**
 * Generic Dot Nut section widget.
 */
abstract class DN_Widget extends Widget_Base {

	/**
	 * Section slug (set by each subclass).
	 *
	 * @var string
	 */
	protected $slug = '';

	/**
	 * Section definition.
	 */
	protected function def() {
		$all = dn_sections();
		return $all[ $this->slug ];
	}

	public function get_name() {
		return 'dn-' . $this->slug;
	}

	public function get_title() {
		return $this->def()['title'];
	}

	public function get_icon() {
		$d = $this->def();
		return isset( $d['icon'] ) ? $d['icon'] : 'eicon-section';
	}

	public function get_categories() {
		return array( 'dotnut' );
	}

	public function get_keywords() {
		return array( 'dot nut', 'dotnut', 'section', $this->slug );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return in_array( $this->slug, array( 'home-products', 'product-grid', 'bulk-grid', 'compare', 'wholesale-enquiry' ), true );
	}

	/**
	 * Product category options.
	 */
	protected static function cat_options() {
		static $opts = null;
		if ( null !== $opts ) {
			return $opts;
		}
		$opts  = array( '' => __( 'All products', 'dotnut' ) );
		$terms = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) : array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$opts[ $t->slug ] = ( $t->parent ? '- ' : '' ) . $t->name;
			}
		}
		return $opts;
	}

	/**
	 * Control arguments for a field.
	 *
	 * @param array $f Field definition: type, label, default, extra.
	 */
	protected static function control_args( $f ) {
		$type    = $f[0];
		$label   = $f[1];
		$default = isset( $f[2] ) ? $f[2] : '';
		$extra   = isset( $f[3] ) && 'repeater' !== $type ? $f[3] : array();
		$args    = array( 'label' => $label );

		switch ( $type ) {
			case 'textarea':
				$args += array( 'type' => Controls_Manager::TEXTAREA, 'default' => $default, 'rows' => 4 );
				break;
			case 'url':
				$args += array(
					'type'        => Controls_Manager::URL,
					'default'     => array( 'url' => $default ),
					'options'     => false,
					'description' => __( 'Tip: {retail}, {wholesale}, {about}, {contact}, {shop}, {cart}, {checkout}, {account}, {legal} link to those pages.', 'dotnut' ),
					'dynamic'     => array( 'active' => true ),
				);
				break;
			case 'image':
				$args += array(
					'type'    => Controls_Manager::MEDIA,
					'default' => array( 'url' => $default ? dn_img_url( $default ) : '' ),
					'dynamic' => array( 'active' => true ),
				);
				break;
			case 'select':
				$args += array( 'type' => Controls_Manager::SELECT, 'default' => $default, 'options' => isset( $extra['options'] ) ? $extra['options'] : array() );
				break;
			case 'switch':
				$args += array( 'type' => Controls_Manager::SWITCHER, 'default' => $default ? 'yes' : '', 'return_value' => 'yes' );
				break;
			case 'number':
				$args += array( 'type' => Controls_Manager::NUMBER, 'default' => $default, 'min' => 0, 'step' => 0.5 );
				break;
			case 'color':
				$args += array( 'type' => Controls_Manager::COLOR, 'default' => $default );
				break;
			case 'product_cat':
				$args += array( 'type' => Controls_Manager::SELECT, 'default' => $default, 'options' => self::cat_options() );
				break;
			default:
				$args += array( 'type' => Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'dynamic' => array( 'active' => true ) );
		}
		return $args;
	}

	protected function register_controls() {
		$this->start_controls_section( 'dn_content', array( 'label' => $this->get_title() ) );

		foreach ( $this->def()['fields'] as $key => $f ) {
			if ( 'repeater' === $f[0] ) {
				$rep        = new Repeater();
				$title_key  = '';
				foreach ( $f[3] as $sk => $sf ) {
					$rep->add_control( $sk, self::control_args( $sf ) );
					if ( ! $title_key && in_array( $sf[0], array( 'text', 'select' ), true ) ) {
						$title_key = $sk;
					}
				}
				$defaults = array();
				foreach ( (array) $f[2] as $row ) {
					$item = array();
					foreach ( $f[3] as $sk => $sf ) {
						$v = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
						if ( 'image' === $sf[0] ) {
							$v = array( 'url' => $v ? dn_img_url( $v ) : '' );
						} elseif ( 'url' === $sf[0] ) {
							$v = array( 'url' => $v );
						}
						$item[ $sk ] = $v;
					}
					$defaults[] = $item;
				}
				$this->add_control(
					$key,
					array(
						'label'       => $f[1],
						'type'        => Controls_Manager::REPEATER,
						'fields'      => $rep->get_controls(),
						'default'     => $defaults,
						'title_field' => $title_key ? '{{{ ' . $title_key . ' }}}' : '',
					)
				);
				continue;
			}
			$this->add_control( $key, self::control_args( $f ) );
		}

		$this->end_controls_section();
	}

	protected function render() {
		dn_section( $this->slug, $this->get_settings_for_display() );
	}

	/**
	 * Sections designed for the inner pages need their stylesheets on the home page too.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return 0 === strpos( $this->get_name(), 'dn-home-' ) ? array() : array( 'dn-shop' );
	}
}
