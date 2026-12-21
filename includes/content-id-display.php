<?php
/**
 * Display WordPress IDs in admin lists and in the front-end toolbar.
 *
 * Hooks are registered after all plugins load so the old Show Pages ID plugin
 * can remain active during the transition without printing duplicate IDs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'plugins_loaded', 'gf_fis_register_content_id_hooks', 20 );

function gf_fis_register_content_id_hooks() {
	if ( function_exists( 'add_id_title_to_table' ) ) {
		return;
	}

	foreach ( array( 'manage_posts_columns', 'manage_pages_columns', 'manage_media_columns', 'manage_edit-comments_columns', 'manage_users_columns' ) as $hook ) {
		add_filter( $hook, 'gf_fis_add_id_column' );
	}

	foreach ( array( 'category', 'post_tag', 'product_cat', 'product_tag' ) as $taxonomy ) {
		add_filter( "manage_edit-{$taxonomy}_columns", 'gf_fis_add_id_column' );
		add_filter( "manage_{$taxonomy}_custom_column", 'gf_fis_render_term_id_column', 10, 3 );
	}

	foreach ( array( 'manage_posts_custom_column', 'manage_pages_custom_column', 'manage_media_custom_column', 'manage_comments_custom_column' ) as $hook ) {
		add_action( $hook, 'gf_fis_render_object_id_column', 10, 2 );
	}

	add_filter( 'manage_users_custom_column', 'gf_fis_render_user_id_column', 10, 3 );
	add_action( 'admin_head', 'gf_fis_content_id_column_style' );
	add_action( 'admin_bar_menu', 'gf_fis_add_content_id_to_toolbar', 9999 );
	add_filter( 'body_class', 'gf_fis_add_content_id_body_class' );
}

function gf_fis_add_id_column( $columns ) {
	$columns['show_id_num'] = __( 'ID' );
	return $columns;
}

function gf_fis_render_object_id_column( $column, $id ) {
	if ( 'show_id_num' === $column ) {
		echo esc_html( (string) $id );
	}
}

function gf_fis_render_term_id_column( $content, $column, $term_id ) {
	return 'show_id_num' === $column ? esc_html( (string) $term_id ) : $content;
}

function gf_fis_render_user_id_column( $content, $column, $user_id ) {
	return 'show_id_num' === $column ? esc_html( (string) $user_id ) : $content;
}

function gf_fis_content_id_column_style() {
	echo '<style>th#show_id_num{width:55px}</style>';
}

function gf_fis_add_content_id_to_toolbar( $admin_bar ) {
	if ( is_admin() || ( ! current_user_can( 'edit_posts' ) && ! current_user_can( 'edit_pages' ) ) ) {
		return;
	}

	$id = 0;
	if ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
	} elseif ( is_singular() || is_category() || is_tag() || is_tax( array( 'product_cat', 'product_tag' ) ) ) {
		$id = (int) get_queried_object_id();
	}

	if ( $id > 0 ) {
		$admin_bar->add_node( array(
			'id'    => 'my_page',
			'title' => 'ID: ' . $id,
			'meta'  => array( 'class' => 'my-toolbar-page' ),
		) );
	}
}

function gf_fis_add_content_id_body_class( $classes ) {
	$id = (int) get_queried_object_id();
	$class = '';

	if ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
		$class = 'page-id-';
	} elseif ( is_singular() ) {
		$class = 'page-id-';
	} elseif ( is_category() || is_tax( 'product_cat' ) ) {
		$class = 'category-id-';
	} elseif ( is_tag() || is_tax( 'product_tag' ) ) {
		$class = 'tag-id-';
	}

	if ( $id > 0 && $class && ! in_array( $class . $id, $classes, true ) ) {
		$classes[] = $class . $id;
	}

	return $classes;
}
