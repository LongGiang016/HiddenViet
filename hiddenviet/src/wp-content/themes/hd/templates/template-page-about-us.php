<?php
/**
 * The template for displaying `About`
 * Template Name: About page
 * Template Post Type: page
 *
 * @author Gaudev
 */

\defined( 'ABSPATH' ) || die;

// header
get_header( 'about' );

if ( have_posts() ) {
	the_post();
}

if ( post_password_required() ) {
	echo get_the_password_form();
	get_footer( 'about' );

	return;
}
// breadcrumbs
\HD_Helper::blockTemplate( 'parts/blocks/breadcrumbs', [ 'title' => get_the_title() ] );

$ACF                   = \HD_Helper::getFields( get_the_ID() );
$about_flexible_content = ! empty( $ACF['about_flexible_content'] ) ? (array) $ACF['about_flexible_content'] : false;
if ( $about_flexible_content ) {

	foreach ( $about_flexible_content as $i => $section ) {
		$section['id'] = $i;
		$acf_fc_layout = $section['acf_fc_layout'] ?? '';

		if ( $acf_fc_layout ) {
			\HD_Helper::blockTemplate( 'parts/about/' . $acf_fc_layout, $section );
		}
	}
}

// footer
get_footer( 'about' );