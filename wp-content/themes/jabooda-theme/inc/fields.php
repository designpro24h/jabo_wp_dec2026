<?php
/**
 * Lightweight field framework used by the homepage meta box and the theme
 * settings page (no ACF / page builder needed).
 *
 * Schema: array of sections:
 *   'section_id' => array( 'title' => '', 'fields' => array( field, ... ) )
 * Field keys: id, type, label, default, desc, placeholder, options, fields (repeater),
 *   add_label, title_field, rows.
 * Types: text, textarea, richtext, url, email, number, image, checkbox, select, repeater, heading.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for a list of fields.
 *
 * @param array $fields Fields.
 * @return array
 */
function jb_fields_defaults( $fields ) {
	$out = array();
	foreach ( $fields as $f ) {
		if ( 'heading' === $f['type'] ) {
			continue;
		}
		$out[ $f['id'] ] = isset( $f['default'] ) ? $f['default'] : ( 'repeater' === $f['type'] ? array() : '' );
	}
	return $out;
}

/**
 * Merge saved values over defaults, section by section and key by key.
 * Repeaters are taken as saved (an empty saved list stays empty).
 *
 * @param array $schema Schema.
 * @param mixed $saved  Saved data.
 * @return array
 */
function jb_fields_merge( $schema, $saved ) {
	$saved = is_array( $saved ) ? $saved : array();
	$data  = array();
	foreach ( $schema as $sid => $section ) {
		$defaults     = jb_fields_defaults( $section['fields'] );
		$current      = isset( $saved[ $sid ] ) && is_array( $saved[ $sid ] ) ? $saved[ $sid ] : null;
		$data[ $sid ] = null === $current ? $defaults : array_merge( $defaults, array_intersect_key( $current, $defaults ) );
		// An emptied image falls back to its default image.
		foreach ( $section['fields'] as $f ) {
			if ( 'image' === $f['type'] && '' === (string) $data[ $sid ][ $f['id'] ] ) {
				$data[ $sid ][ $f['id'] ] = $defaults[ $f['id'] ];
			}
		}
	}
	return $data;
}

/**
 * Options of a select field ('options' array or 'options_cb' callable).
 *
 * @param array $f Field.
 * @return array
 */
function jb_field_options( $f ) {
	if ( ! empty( $f['options_cb'] ) && is_callable( $f['options_cb'] ) ) {
		return (array) call_user_func( $f['options_cb'] );
	}
	return isset( $f['options'] ) ? (array) $f['options'] : array();
}

/**
 * Sanitize a single value by field type.
 *
 * @param array $f     Field.
 * @param mixed $value Raw value.
 * @return mixed
 */
function jb_field_sanitize( $f, $value ) {
	switch ( $f['type'] ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'richtext':
			return trim( jb_inline( (string) $value ) );
		case 'url':
			$value = trim( (string) $value );
			// Allow anchors (#section) and relative paths as well as full URLs.
			return ( '' !== $value && ( '#' === $value[0] || '/' === $value[0] ) ) ? sanitize_text_field( $value ) : esc_url_raw( $value );
		case 'email':
			return sanitize_email( (string) $value );
		case 'number':
			return '' === $value ? '' : (string) absint( $value );
		case 'image':
			$value = trim( (string) $value );
			if ( absint( $value ) ) {
				return (string) absint( $value );
			}
			// Bundled theme images are referenced as "asset:file.ext".
			return preg_match( '/^asset:[a-z0-9._-]+$/i', $value ) ? $value : '';
		case 'checkbox':
			return empty( $value ) ? '0' : '1';
		case 'html':
			return trim( wp_kses_post( (string) $value ) );
		case 'select':
			$value   = (string) $value;
			$options = jb_field_options( $f );
			return ( '' === $value || isset( $options[ $value ] ) ) ? $value : (string) ( isset( $f['default'] ) ? $f['default'] : '' );
		case 'repeater':
			$rows = array();
			if ( is_array( $value ) ) {
				foreach ( $value as $key => $row ) {
					if ( '__INDEX__' === (string) $key || ! is_array( $row ) ) {
						continue;
					}
					$rows[] = jb_fields_sanitize_list( $f['fields'], $row );
				}
			}
			return $rows;
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Sanitize a list of fields from raw input.
 *
 * @param array $fields Fields.
 * @param array $input  Raw input.
 * @return array
 */
function jb_fields_sanitize_list( $fields, $input ) {
	$out = array();
	foreach ( $fields as $f ) {
		if ( 'heading' === $f['type'] ) {
			continue;
		}
		$raw             = isset( $input[ $f['id'] ] ) ? $input[ $f['id'] ] : ( 'checkbox' === $f['type'] ? '0' : '' );
		$out[ $f['id'] ] = jb_field_sanitize( $f, $raw );
	}
	return $out;
}

/**
 * Sanitize a whole schema.
 *
 * @param array $schema Schema.
 * @param array $input  Raw input (already unslashed is fine; unslash is idempotent for our usage).
 * @return array
 */
function jb_fields_sanitize( $schema, $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = array();
	foreach ( $schema as $sid => $section ) {
		$out[ $sid ] = jb_fields_sanitize_list( $section['fields'], isset( $input[ $sid ] ) ? $input[ $sid ] : array() );
	}
	return $out;
}

/**
 * Render one field.
 *
 * @param array  $f     Field.
 * @param mixed  $value Value.
 * @param string $name  Input name.
 */
function jb_field_render( $f, $value, $name ) {
	$id    = 'jbf-' . md5( $name );
	$type  = $f['type'];
	$label = isset( $f['label'] ) ? $f['label'] : '';
	$desc  = isset( $f['desc'] ) ? $f['desc'] : '';
	$ph    = isset( $f['placeholder'] ) ? $f['placeholder'] : '';

	if ( 'heading' === $type ) {
		echo '<h4 class="jbf-heading">' . esc_html( $label ) . '</h4>';
		if ( $desc ) {
			echo '<p class="jbf-desc">' . wp_kses_post( $desc ) . '</p>';
		}
		return;
	}

	echo '<div class="jbf-field jbf-field--' . esc_attr( $type ) . '">';
	if ( 'checkbox' !== $type ) {
		echo '<label class="jbf-label" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
	}

	switch ( $type ) {
		case 'textarea':
		case 'richtext':
		case 'html':
			$rows = isset( $f['rows'] ) ? (int) $f['rows'] : ( 'html' === $type ? 6 : 3 );
			printf( '<textarea class="widefat" id="%s" name="%s" rows="%d" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) $rows, esc_attr( $ph ), esc_textarea( (string) $value ) );
			if ( 'html' === $type ) {
				$desc = trim( $desc . ' ' . __( 'HTML allowed (paragraphs, &lt;strong&gt;, &lt;ul&gt;&lt;li&gt;, links). Empty line = new paragraph.', 'jabooda' ) );
			}
			if ( 'richtext' === $type ) {
				$desc = trim( $desc . ' ' . __( 'Allowed: &lt;strong&gt;, &lt;em&gt;, &lt;br&gt;, &lt;a&gt;. Leave an empty line to start a new paragraph.', 'jabooda' ) );
			}
			break;

		case 'checkbox':
			printf(
				'<label class="jbf-check"><input type="hidden" name="%2$s" value="0"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( '1', (string) $value, false ),
				esc_html( $label )
			);
			break;

		case 'select':
			printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( jb_field_options( $f ) as $k => $opt ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( (string) $k, (string) $value, false ), esc_html( $opt ) );
			}
			echo '</select>';
			break;

		case 'image':
			$default   = isset( $f['default'] ) ? (string) $f['default'] : '';
			$value     = (string) $value;
			$src       = jb_img_url( '' !== $value ? $value : $default, 'medium' );
			$is_theme  = ( '' === $value && '' !== $default ) || 0 === strpos( $value, 'asset:' );
			printf(
				'<div class="jbf-image" data-default-src="%1$s"><input type="hidden" id="%2$s" name="%3$s" value="%4$s"><div class="jbf-image__preview">%5$s</div><div class="jbf-image__actions"><button type="button" class="button jbf-image__choose">%6$s</button> <button type="button" class="button-link jbf-image__remove"%7$s>%8$s</button> <span class="jbf-image__badge"%9$s>%10$s</span></div></div>',
				esc_attr( jb_img_url( $default, 'medium' ) ),
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				$src ? '<img src="' . esc_url( $src ) . '" alt="">' : '',
				esc_html__( 'Choose image', 'jabooda' ),
				'' === $value ? ' hidden' : '',
				'' !== $default ? esc_html__( 'Reset to default', 'jabooda' ) : esc_html__( 'Remove', 'jabooda' ),
				$is_theme ? '' : ' hidden',
				esc_html__( 'Theme image', 'jabooda' )
			);
			break;

		case 'repeater':
			$rows        = is_array( $value ) ? $value : array();
			$title_field = isset( $f['title_field'] ) ? $f['title_field'] : '';
			echo '<div class="jbf-repeater" data-name="' . esc_attr( $name ) . '">';
			echo '<div class="jbf-repeater__rows">';
			foreach ( array_values( $rows ) as $i => $row ) {
				jb_repeater_row( $f, $row, $name . '[' . $i . ']', $title_field );
			}
			echo '</div>';
			echo '<script type="text/html" class="jbf-repeater__tpl">';
			ob_start();
			jb_repeater_row( $f, jb_fields_defaults_blank( $f['fields'] ), $name . '[__INDEX__]', $title_field, true );
			echo str_replace( '</script>', '<\/script>', ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built above with escaping.
			echo '</script>';
			printf( '<button type="button" class="button jbf-repeater__add">+ %s</button>', esc_html( isset( $f['add_label'] ) ? $f['add_label'] : __( 'Add item', 'jabooda' ) ) );
			echo '</div>';
			break;

		default:
			$input_type = in_array( $type, array( 'url', 'email', 'number' ), true ) ? ( 'url' === $type ? 'text' : $type ) : 'text';
			printf( '<input class="widefat" type="%s" id="%s" name="%s" value="%s" placeholder="%s">', esc_attr( $input_type ), esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), esc_attr( $ph ) );
	}

	if ( $desc ) {
		echo '<p class="jbf-desc">' . wp_kses_post( $desc ) . '</p>';
	}
	echo '</div>';
}

/**
 * Blank values for a new repeater row (images keep their default for preview only).
 *
 * @param array $fields Fields.
 * @return array
 */
function jb_fields_defaults_blank( $fields ) {
	$out = array();
	foreach ( $fields as $f ) {
		if ( 'heading' === $f['type'] ) {
			continue;
		}
		$out[ $f['id'] ] = 'checkbox' === $f['type'] ? '1' : '';
	}
	return $out;
}

/**
 * Render one repeater row.
 *
 * @param array  $f           Repeater field.
 * @param array  $row         Row values.
 * @param string $name        Row input name prefix.
 * @param string $title_field Sub-field used as the row title.
 * @param bool   $is_tpl      Whether this is the JS template.
 */
function jb_repeater_row( $f, $row, $name, $title_field, $is_tpl = false ) {
	$title = ( $title_field && ! empty( $row[ $title_field ] ) ) ? wp_strip_all_tags( $row[ $title_field ] ) : __( 'New item', 'jabooda' );
	echo '<div class="jbf-row' . ( $is_tpl ? ' is-open' : '' ) . '">';
	echo '<div class="jbf-row__head"><span class="jbf-row__handle dashicons dashicons-move" title="' . esc_attr__( 'Drag to reorder', 'jabooda' ) . '"></span>';
	echo '<button type="button" class="jbf-row__toggle"><span class="jbf-row__title" data-title-field="' . esc_attr( $title_field ) . '">' . esc_html( $title ) . '</span></button>';
	echo '<button type="button" class="button-link jbf-row__remove">' . esc_html__( 'Remove', 'jabooda' ) . '</button></div>';
	echo '<div class="jbf-row__body">';
	foreach ( $f['fields'] as $sub ) {
		$val = isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '';
		jb_field_render( $sub, $val, $name . '[' . $sub['id'] . ']' );
	}
	echo '</div></div>';
}

/**
 * Render a full schema as a tabbed panel.
 *
 * @param array  $schema Schema.
 * @param array  $data   Values (merged with defaults).
 * @param string $base   Base input name.
 */
function jb_fields_render_tabs( $schema, $data, $base ) {
	$prefix = substr( md5( $base ), 0, 6 ) . '-';
	echo '<div class="jbf-tabs">';
	echo '<ul class="jbf-tabs__nav">';
	$first = true;
	foreach ( $schema as $sid => $section ) {
		printf( '<li><a href="#jbf-tab-%1$s" class="%2$s">%3$s</a></li>', esc_attr( $prefix . $sid ), $first ? 'is-active' : '', esc_html( $section['title'] ) );
		$first = false;
	}
	echo '</ul><div class="jbf-tabs__panels">';
	$first = true;
	foreach ( $schema as $sid => $section ) {
		printf( '<div class="jbf-tabs__panel%s" id="jbf-tab-%s">', $first ? ' is-active' : '', esc_attr( $prefix . $sid ) );
		if ( ! empty( $section['desc'] ) ) {
			echo '<p class="jbf-section-desc">' . wp_kses_post( $section['desc'] ) . '</p>';
		}
		foreach ( $section['fields'] as $f ) {
			$val = 'heading' === $f['type'] ? '' : ( isset( $data[ $sid ][ $f['id'] ] ) ? $data[ $sid ][ $f['id'] ] : '' );
			jb_field_render( $f, $val, $base . '[' . $sid . '][' . ( isset( $f['id'] ) ? $f['id'] : '' ) . ']' );
		}
		echo '</div>';
		$first = false;
	}
	echo '</div></div>';
}
