<?php
/**
 * Allow-list SVG sanitizer for logo previews.
 *
 * The OneDollarLogoMaker service already cleans its artwork, but the plugin
 * never trusts remote markup: every SVG is parsed and rebuilt here from a
 * fixed list of drawing elements and attributes before it reaches the admin
 * page. Scripts, event handlers, foreignObject, external links and remote CSS
 * are removed.
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOMDocument property names.

/**
 * SVG sanitizer.
 */
class ODLM_Svg {

	const MAX_BYTES = 600000;

	/**
	 * Allowed elements (lowercase).
	 *
	 * @var string[]
	 */
	private static $elements = array(
		'svg',
		'g',
		'defs',
		'title',
		'desc',
		'style',
		'symbol',
		'use',
		'path',
		'rect',
		'circle',
		'ellipse',
		'line',
		'polyline',
		'polygon',
		'text',
		'tspan',
		'textpath',
		'lineargradient',
		'radialgradient',
		'stop',
		'pattern',
		'clippath',
		'mask',
		'filter',
		'feblend',
		'fecolormatrix',
		'fecomposite',
		'feflood',
		'fegaussianblur',
		'femerge',
		'femergenode',
		'feoffset',
		'fedropshadow',
		'femorphology',
	);

	/**
	 * Allowed attributes (lowercase), on any allowed element.
	 *
	 * @var string[]
	 */
	private static $attributes = array(
		'id',
		'class',
		'style',
		'viewbox',
		'width',
		'height',
		'x',
		'y',
		'x1',
		'x2',
		'y1',
		'y2',
		'cx',
		'cy',
		'r',
		'rx',
		'ry',
		'd',
		'points',
		'transform',
		'fill',
		'fill-opacity',
		'fill-rule',
		'stroke',
		'stroke-width',
		'stroke-opacity',
		'stroke-linecap',
		'stroke-linejoin',
		'stroke-miterlimit',
		'stroke-dasharray',
		'stroke-dashoffset',
		'opacity',
		'clip-path',
		'clip-rule',
		'mask',
		'filter',
		'offset',
		'stop-color',
		'stop-opacity',
		'gradientunits',
		'gradienttransform',
		'spreadmethod',
		'fx',
		'fy',
		'patternunits',
		'patterncontentunits',
		'patterntransform',
		'clippathunits',
		'maskunits',
		'maskcontentunits',
		'preserveaspectratio',
		'xmlns',
		'xmlns:xlink',
		'version',
		'font-family',
		'font-size',
		'font-weight',
		'font-style',
		'letter-spacing',
		'word-spacing',
		'text-anchor',
		'dominant-baseline',
		'alignment-baseline',
		'baseline-shift',
		'dx',
		'dy',
		'rotate',
		'textlength',
		'lengthadjust',
		'startoffset',
		'display',
		'visibility',
		'isolation',
		'mix-blend-mode',
		'in',
		'in2',
		'result',
		'stddeviation',
		'mode',
		'type',
		'values',
		'operator',
		'k1',
		'k2',
		'k3',
		'k4',
		'flood-color',
		'flood-opacity',
		'radius',
		'href',
		'xlink:href',
		'enable-background',
		'xml:space',
		'data-name',
	);

	/**
	 * Clean SVG markup. Returns '' when it is not a usable SVG.
	 *
	 * @param string $markup Raw SVG.
	 * @return string
	 */
	public static function sanitize( $markup ) {
		$markup = (string) $markup;
		if ( '' === $markup || strlen( $markup ) > self::MAX_BYTES || ! class_exists( 'DOMDocument' ) ) {
			return '';
		}
		$start = stripos( $markup, '<svg' );
		if ( false === $start ) {
			return '';
		}
		$markup = substr( $markup, $start );
		// No DTDs or entities.
		if ( false !== stripos( $markup, '<!ENTITY' ) || false !== stripos( $markup, '<!DOCTYPE' ) ) {
			return '';
		}

		$dom      = new DOMDocument();
		$previous = libxml_use_internal_errors( true );
		$loaded   = $dom->loadXML( $markup, LIBXML_NONET | LIBXML_COMPACT );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous );
		if ( ! $loaded || ! $dom->documentElement || 'svg' !== strtolower( $dom->documentElement->localName ) ) {
			return '';
		}

		self::clean_node( $dom->documentElement );
		$out = $dom->saveXML( $dom->documentElement );
		return is_string( $out ) ? $out : '';
	}

	/**
	 * Recursively remove anything not allowed.
	 *
	 * @param DOMElement $el Element.
	 */
	private static function clean_node( DOMElement $el ) {
		// Attributes.
		$remove = array();
		foreach ( $el->attributes as $attr ) {
			$name = strtolower( $attr->nodeName );
			if ( ! in_array( $name, self::$attributes, true ) || 0 === strpos( $name, 'on' ) ) {
				$remove[] = $attr->nodeName;
				continue;
			}
			$value = (string) $attr->nodeValue;
			if ( 'href' === $name || 'xlink:href' === $name ) {
				if ( '#' !== substr( trim( $value ), 0, 1 ) ) {
					$remove[] = $attr->nodeName;
				}
				continue;
			}
			if ( preg_match( '/javascript:|expression\s*\(|@import/i', $value ) ) {
				$remove[] = $attr->nodeName;
				continue;
			}
			if ( false !== stripos( $value, 'url(' ) ) {
				$attr->nodeValue = self::clean_css( $value );
			}
		}
		foreach ( $remove as $name ) {
			$el->removeAttribute( $name );
		}

		// Children.
		$children = array();
		foreach ( $el->childNodes as $child ) {
			$children[] = $child;
		}
		foreach ( $children as $child ) {
			if ( XML_ELEMENT_NODE === $child->nodeType ) {
				if ( in_array( strtolower( $child->localName ), self::$elements, true ) ) {
					self::clean_node( $child );
				} else {
					$el->removeChild( $child );
				}
			} elseif ( XML_TEXT_NODE === $child->nodeType || XML_CDATA_SECTION_NODE === $child->nodeType ) {
				if ( 'style' === strtolower( $el->localName ) ) {
					$child->nodeValue = self::clean_css( $child->nodeValue );
				}
			} else {
				// Comments, processing instructions, entity references.
				$el->removeChild( $child );
			}
		}
	}

	/**
	 * Remove remote references from CSS: only url(#id) stays.
	 *
	 * @param string $css CSS text.
	 * @return string
	 */
	private static function clean_css( $css ) {
		$css = preg_replace( '/@import[^;]*;?/i', '', (string) $css );
		$css = preg_replace( '/url\(\s*([\'"]?)(?!#)[^)]*\1\s*\)/i', 'none', $css );
		$css = preg_replace( '/expression\s*\(|javascript:|behavior\s*:|-moz-binding/i', '', $css );
		return (string) $css;
	}
}
