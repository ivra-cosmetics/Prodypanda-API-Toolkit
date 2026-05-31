<?php
/**
 * Plugin Name: Prodypanda API Toolkit
 * Description: A lightweight, strictly-coded WordPress plugin registering a custom post type and a secure REST API endpoint.
 * Version: 1.0.0
 * Author: Naserdine
 * Text Domain: prodypanda-api-toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Prodypanda_API_Toolkit {

    public function __construct() {
        add_action( 'init', array( $this, 'register_custom_post_type' ) );
        add_action( 'rest_api_init', array( $this, 'register_custom_endpoint' ) );
    }

    public function register_custom_post_type() {
        $labels = array(
            'name'                  => esc_html__( 'Toolkit Items', 'prodypanda-api-toolkit' ),
            'singular_name'         => esc_html__( 'Toolkit Item', 'prodypanda-api-toolkit' ),
            'menu_name'             => esc_html__( 'Toolkit Items', 'prodypanda-api-toolkit' ),
            'name_admin_bar'        => esc_html__( 'Toolkit Item', 'prodypanda-api-toolkit' ),
            'add_new'               => esc_html__( 'Add New', 'prodypanda-api-toolkit' ),
            'add_new_item'          => esc_html__( 'Add New Toolkit Item', 'prodypanda-api-toolkit' ),
            'new_item'              => esc_html__( 'New Toolkit Item', 'prodypanda-api-toolkit' ),
            'edit_item'             => esc_html__( 'Edit Toolkit Item', 'prodypanda-api-toolkit' ),
            'view_item'             => esc_html__( 'View Toolkit Item', 'prodypanda-api-toolkit' ),
            'all_items'             => esc_html__( 'All Toolkit Items', 'prodypanda-api-toolkit' ),
            'search_items'          => esc_html__( 'Search Toolkit Items', 'prodypanda-api-toolkit' ),
            'not_found'             => esc_html__( 'No toolkit items found.', 'prodypanda-api-toolkit' ),
            'not_found_in_trash'    => esc_html__( 'No toolkit items found in Trash.', 'prodypanda-api-toolkit' )
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'toolkit-item' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-admin-tools',
            'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
            'show_in_rest'       => true,
        );

        register_post_type( 'prodypanda_toolkit', $args );
    }

    public function register_custom_endpoint() {
        register_rest_route( 'prodypanda/v1', '/items', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_toolkit_items' ),
            'permission_callback' => '__return_true'
        ) );
    }

    public function get_toolkit_items( WP_REST_Request $request ) {
        $args = array(
            'post_type'      => 'prodypanda_toolkit',
            'posts_per_page' => 10,
            'post_status'    => 'publish',
        );

        $query = new WP_Query( $args );
        $data  = array();

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $data[] = array(
                    'id'    => get_the_ID(),
                    'title' => get_the_title(),
                    'link'  => get_permalink(),
                );
            }
            wp_reset_postdata();
        }

        return rest_ensure_response( $data );
    }
}

new Prodypanda_API_Toolkit();
