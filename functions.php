<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue styles & scripts
 */
function astra_child_enqueue_assets() {

    wp_enqueue_style(
        'astra-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        ['astra-parent-style'],
        time()
    );

    if ( is_page_template('template-home.php') ) {
        wp_enqueue_style(
            'home-css',
            get_stylesheet_directory_uri() . '/assets/css/home.css',
            [],
            time()
        );

        wp_enqueue_script(
            'home-js',
            get_stylesheet_directory_uri() . '/assets/js/home.js',
            ['jquery'],
            time(),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_assets');


function blc_register_tools_cpt() {

    $labels = array(
        'name'               => 'Tools',
        'singular_name'      => 'Tool',
        'menu_name'          => 'Tools',
        'add_new'            => 'Add New Tool',
        'add_new_item'       => 'Add New Tool',
        'edit_item'          => 'Edit Tool',
        'new_item'           => 'New Tool',
        'view_item'          => 'View Tool',
        'search_items'       => 'Search Tools',
        'not_found'          => 'No tools found',
        'not_found_in_trash' => 'No tools found in Trash',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'tools',
            'with_front' => false
        ),
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ),
        'taxonomies'         => array('tool_category'), // ADD THIS
        'show_in_rest'       => true, // IMPORTANT for SEO & future Gutenberg
        'menu_icon'          => 'dashicons-admin-tools'
    );

    register_post_type('tool', $args);
}

add_action('init', 'blc_register_tools_cpt');

function blc_register_tool_taxonomy() {

    register_taxonomy(
        'tool_category',
        'tool',
        array(
            'label'             => 'Tool Categories',
            'hierarchical'      => true, // Like post categories
            'show_ui'           => true,
            'show_admin_column' => true,
            'rewrite'           => array(
                'slug' => 'tools-category'
            ),
            'show_in_rest'      => true // Important for SEO & editor
        )
    );
}

add_action('init', 'blc_register_tool_taxonomy');

add_action( 'after_setup_theme', function () {
    add_theme_support( 'post-thumbnails', array( 'tool' ) );
});



function blc_register_portfolio_post_type() {

    $labels = array(
        'name'                  => 'Portfolios',
        'singular_name'         => 'Portfolio',
        'menu_name'             => 'Portfolios',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Portfolio',
        'edit_item'             => 'Edit Portfolio',
        'new_item'              => 'New Portfolio',
        'view_item'             => 'View Portfolio',
        'search_items'          => 'Search Portfolios',
        'not_found'             => 'No portfolios found',
        'not_found_in_trash'    => 'No portfolios found in Trash',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'portfolio'),
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'custom-fields'
        ),
        'show_in_rest'       => true,
    );

    register_post_type('portfolio', $args);
}

add_action('init', 'blc_register_portfolio_post_type');

echo "hello world";