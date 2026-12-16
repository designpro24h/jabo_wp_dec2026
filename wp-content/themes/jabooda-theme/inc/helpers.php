<?php
/**
 * Small template helpers.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve an image value to a URL.
 *
 * An image value is either an attachment ID (set from the dashboard), an
 * "asset:file.jpg" reference to a bundled theme image (used as default), or a URL.
 *
 * @param mixed  $value Image value.
 * @param string $size  Image size for attachments.
 * @return string
 */
function jb_img_url( $value, $size = 'full' ) {
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		$url = wp_get_attachment_image_url( (int) $value, $size );
		return $url ? $url : '';
	}
	if ( is_string( $value ) && 0 === strpos( $value, 'asset:' ) ) {
		return JB_URI . '/assets/images/' . substr( $value, 6 );
	}
	if ( is_string( $value ) && preg_match( '#^(https?:)?//#', $value ) ) {
		return $value;
	}
	return '';
}

/**
 * Output an <img> for an image value. Attachments get srcset/sizes from WordPress.
 *
 * @param mixed  $value Image value.
 * @param string $size  Image size.
 * @param array  $attr  Extra attributes (class, alt, loading, sizes...).
 * @return string HTML.
 */
function jb_img( $value, $size = 'large', $attr = array() ) {
	$attr = wp_parse_args(
		$attr,
		array(
			'class'    => '',
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		if ( '' === $attr['alt'] ) {
			$attr['alt'] = (string) get_post_meta( (int) $value, '_wp_attachment_image_alt', true );
		}
		return wp_get_attachment_image( (int) $value, $size, false, $attr );
	}
	$src = jb_img_url( $value, $size );
	if ( ! $src ) {
		return '';
	}
	$html = '<img src="' . esc_url( $src ) . '"';
	foreach ( $attr as $k => $v ) {
		if ( '' === $v && 'alt' !== $k ) {
			continue;
		}
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/**
 * Allowed inline HTML for short rich texts (bold highlights, line breaks, links).
 *
 * @param string $text Text.
 * @return string
 */
function jb_inline( $text ) {
	return wp_kses(
		(string) $text,
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'span'   => array( 'class' => array() ),
			'a'      => array(
				'href'   => array(),
				'target' => array(),
				'rel'    => array(),
			),
		)
	);
}

/**
 * Convert a multi-line text into paragraphs, keeping inline HTML.
 *
 * @param string $text  Text.
 * @param string $class Paragraph class.
 * @return string
 */
function jb_paragraphs( $text, $class = '' ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return '';
	}
	$parts = preg_split( "/\R{2,}/", $text );
	$out   = '';
	foreach ( $parts as $p ) {
		$out .= '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . nl2br( jb_inline( trim( $p ) ) ) . '</p>';
	}
	return $out;
}

/**
 * Inline SVG icons (stroke/fill use currentColor so CSS controls the color).
 *
 * @param string $name  Icon name.
 * @param int    $size  Size in px.
 * @param string $class Extra class.
 * @return string
 */
function jb_icon( $name, $size = 24, $class = '' ) {
	$paths = array(
		'phone'     => '<path d="M3.586 3.586A2 2 0 0 0 3 5v1c0 8.284 6.716 15 15 15h1a2 2 0 0 0 2-2v-3.279a1 1 0 0 0-.684-.949l-4.493-1.498a1 1 0 0 0-1.21.502l-1.13 2.257a12.04 12.04 0 0 1-5.516-5.516l2.257-1.13a1 1 0 0 0 .502-1.21L9.228 3.684A1 1 0 0 0 8.28 3H5a2 2 0 0 0-1.414.586Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>',
		'mail'      => '<path d="M3 8l7.89 5.26a2 2 0 0 0 2.22 0L21 8M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>',
		'globe'     => '<path d="M21 12a9 9 0 0 1-9 9m9-9a9 9 0 0 0-9-9m9 9H3m9 9a9 9 0 0 1-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 0 1 9-9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevrons'  => '<path d="M9.5 7 6 10.5 2.5 7m7-4L6 6.5 2.5 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
		'arrow'     => '<path d="M17 8l4 4m0 0-4 4m4-4H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'menu'      => '<path d="M17.333 24h9.334M5.333 8h21.334M5.333 16h21.334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'close'     => '<path d="M8 8l16 16M24 8 8 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'facebook'  => '<path fill="currentColor" fill-rule="evenodd" d="M13.635 20.727v-7.961h2.723l.409-3.104h-3.132V7.681c0-.898.253-1.51 1.568-1.51l1.674-.001V3.394c-.29-.037-1.283-.121-2.44-.121-2.415 0-4.069 1.446-4.069 4.101v2.288H7.636v3.104h2.732v7.961h3.267Z"/>',
		'instagram' => '<path fill="currentColor" fill-rule="evenodd" d="M7.6 2.182h8.8c2.987 0 5.418 2.43 5.418 5.419v8.798c0 2.988-2.43 5.419-5.419 5.419H7.6a5.425 5.425 0 0 1-5.419-5.419V7.601C2.182 4.613 4.613 2.182 7.6 2.182Zm8.8 17.894a3.681 3.681 0 0 0 3.676-3.677V7.6A3.681 3.681 0 0 0 16.4 3.924H7.6A3.681 3.681 0 0 0 3.924 7.6v8.798A3.681 3.681 0 0 0 7.6 20.076h8.8ZM6.9 12c0-2.812 2.288-5.1 5.1-5.1 2.812 0 5.1 2.288 5.1 5.1 0 2.812-2.288 5.1-5.1 5.1-2.812 0-5.1-2.288-5.1-5.1Zm1.752 0A3.351 3.351 0 0 0 12 15.347 3.351 3.351 0 0 0 15.347 12 3.351 3.351 0 0 0 12 8.653 3.351 3.351 0 0 0 8.653 12Zm8.684-6.598a1.29 1.29 0 0 0-1.289 1.288c0 .339.138.672.378.912.24.239.572.377.911.377.34 0 .672-.138.912-.377a1.296 1.296 0 0 0 0-1.823 1.294 1.294 0 0 0-.912-.377Z"/>',
		'linkedin'  => '<path fill="currentColor" d="M19.2 3H4.8C3.81 3 3 3.81 3 4.8v14.4c0 .99.81 1.8 1.8 1.8h14.4c.99 0 1.8-.81 1.8-1.8V4.8c0-.99-.81-1.8-1.8-1.8ZM8.4 18.3H5.7v-8.1h2.7v8.1ZM7.05 8.67c-.9 0-1.62-.72-1.62-1.62 0-.9.72-1.62 1.62-1.62.9 0 1.62.72 1.62 1.62 0 .9-.72 1.62-1.62 1.62ZM18.3 18.3h-2.7v-4.77c0-.72-.63-1.35-1.35-1.35-.72 0-1.35.63-1.35 1.35v4.77H10.2v-8.1h2.7v1.08c.45-.72 1.44-1.26 2.25-1.26 1.71 0 3.15 1.44 3.15 3.15v5.13Z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	$box = 'chevrons' === $name ? '0 0 12 13' : ( in_array( $name, array( 'menu', 'close' ), true ) ? '0 0 32 32' : '0 0 24 24' );
	return '<svg class="jb-icon jb-icon--' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="' . $box . '" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Expand / Collapse text button contents.
 *
 * @param string $label Label.
 * @return string
 */
function jb_expand_label( $label = '', $close = '' ) {
	$label = $label ? $label : __( 'Expand', 'jabooda' );
	$close = $close ? $close : __( 'Collapse', 'jabooda' );
	return '<span class="jb-textbtn__open">' . esc_html( $label ) . '</span><span class="jb-textbtn__close">' . esc_html( $close ) . '</span>' . jb_icon( 'chevrons', 12 );
}

/**
 * Whether a section is enabled (checkbox field, default on).
 *
 * @param array $section Section data.
 * @return bool
 */
function jb_section_on( $section ) {
	return ! isset( $section['enabled'] ) || '1' === (string) $section['enabled'];
}
