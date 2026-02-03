<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SR_Post_Type {

    public static function register() {
        add_action( 'init', array( __CLASS__, 'register_post_type' ) );
        add_action( 'init', array( __CLASS__, 'register_taxonomy' ) );
    }

    /**
     * Register the "recipe" custom post type.
     */
    public static function register_post_type() {
        $labels = array(
            'name'                  => 'Recipes',
            'singular_name'         => 'Recipe',
            'add_new'               => 'Add New Recipe',
            'add_new_item'          => 'Add New Recipe',
            'edit_item'             => 'Edit Recipe',
            'new_item'              => 'New Recipe',
            'view_item'             => 'View Recipe',
            'search_items'          => 'Search Recipes',
            'not_found'             => 'No recipes found',
            'not_found_in_trash'    => 'No recipes found in Trash',
            'all_items'             => 'All Recipes',
            'menu_name'             => 'Recipes',
        );

        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'has_archive'         => true,
            'rewrite'             => array( 'slug' => 'recipe' ),
            'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
            'menu_icon'           => 'dashicons-carrot',
            'show_in_rest'        => true,
            'taxonomies'          => array( 'recipe_tag' ),
        );

        register_post_type( 'recipe', $args );
    }

    /**
     * Register the "recipe_tag" taxonomy.
     */
    public static function register_taxonomy() {
        $labels = array(
            'name'              => 'Recipe Tags',
            'singular_name'     => 'Recipe Tag',
            'search_items'      => 'Search Recipe Tags',
            'all_items'         => 'All Recipe Tags',
            'edit_item'         => 'Edit Recipe Tag',
            'update_item'       => 'Update Recipe Tag',
            'add_new_item'      => 'Add New Recipe Tag',
            'new_item_name'     => 'New Recipe Tag Name',
            'menu_name'         => 'Recipe Tags',
        );

        register_taxonomy( 'recipe_tag', 'recipe', array(
            'labels'            => $labels,
            'hierarchical'      => false,
            'public'            => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'recipe-tag' ),
            'show_admin_column' => true,
        ) );
    }
}
