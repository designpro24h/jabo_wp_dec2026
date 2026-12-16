<?php
/**
 * Home: Partner with us banner.
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

// In the homepage design the supporting text is only shown on mobile.
jb_cta_band( array_merge( $args, array( 'text_mobile_only' => true ) ) );
