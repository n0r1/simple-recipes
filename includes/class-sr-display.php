<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SR_Display {

    public static function register() {
        add_filter( 'the_content', array( __CLASS__, 'filter_recipe_content' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
    }

    /**
     * Enqueue frontend styles only when displaying a recipe.
     */
    public static function enqueue_styles() {
        if ( is_singular( 'recipe' ) || is_post_type_archive( 'recipe' ) ) {
            wp_enqueue_style(
                'sr-public',
                SR_PLUGIN_URL . 'assets/public/recipe.css',
                array(),
                SR_VERSION
            );
        }
    }

    /**
     * Wrap the default editor content (method) with recipe meta on single recipe pages.
     */
    public static function filter_recipe_content( $content ) {
        if ( ! is_singular( 'recipe' ) || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $post_id = get_the_ID();
        $out = '<div class="sr-recipe">';

        // --- Time / Yield bar ---
        $out .= self::render_time_bar( $post_id );

        // --- Ingredients ---
        $out .= self::render_ingredients( $post_id );

        // --- Method (the editor content) ---
        $out .= '<div class="sr-section sr-method">';
        $out .= '<h2 class="sr-section-title">Method</h2>';
        $out .= '<div class="sr-method-body">' . $content . '</div>';
        $out .= '</div>';

        // --- Notes ---
        $notes = get_post_meta( $post_id, '_sr_notes', true );
        if ( ! empty( $notes ) ) {
            $out .= '<div class="sr-section sr-notes">';
            $out .= '<h2 class="sr-section-title">Notes</h2>';
            $out .= '<div class="sr-notes-body">' . wpautop( esc_html( $notes ) ) . '</div>';
            $out .= '</div>';
        }

        // --- Tags ---
        $tags = get_the_term_list( $post_id, 'recipe_tag', '', ', ', '' );
        if ( $tags && ! is_wp_error( $tags ) ) {
            $out .= '<div class="sr-section sr-tags">';
            $out .= '<span class="sr-tags-label">Tags:</span> ' . $tags;
            $out .= '</div>';
        }

        $out .= '</div><!-- .sr-recipe -->';

        return $out;
    }

    /* ------------------------------------------------------------------
     * Partials
     * ----------------------------------------------------------------*/

    private static function render_time_bar( $post_id ) {
        $prep   = (int) get_post_meta( $post_id, '_sr_prep_time', true );
        $cook   = (int) get_post_meta( $post_id, '_sr_cook_time', true );
        $addl   = (int) get_post_meta( $post_id, '_sr_additional_time', true );
        $addl_l = get_post_meta( $post_id, '_sr_additional_time_label', true );
        $yield  = get_post_meta( $post_id, '_sr_yield', true );
        $total  = $prep + $cook + $addl;

        if ( ! $prep && ! $cook && ! $addl && ! $yield ) {
            return '';
        }

        $out = '<div class="sr-time-bar">';

        if ( $prep ) {
            $out .= '<div class="sr-time-item">';
            $out .= '<span class="sr-time-label">Prep</span>';
            $out .= '<span class="sr-time-value">' . esc_html( SR_Meta_Boxes::format_duration( $prep ) ) . '</span>';
            $out .= '</div>';
        }

        if ( $cook ) {
            $out .= '<div class="sr-time-item">';
            $out .= '<span class="sr-time-label">Cook</span>';
            $out .= '<span class="sr-time-value">' . esc_html( SR_Meta_Boxes::format_duration( $cook ) ) . '</span>';
            $out .= '</div>';
        }

        if ( $addl ) {
            $label = ! empty( $addl_l ) ? $addl_l : 'Additional';
            $out .= '<div class="sr-time-item">';
            $out .= '<span class="sr-time-label">' . esc_html( $label ) . '</span>';
            $out .= '<span class="sr-time-value">' . esc_html( SR_Meta_Boxes::format_duration( $addl ) ) . '</span>';
            $out .= '</div>';
        }

        if ( $total > 0 ) {
            $out .= '<div class="sr-time-item sr-time-total">';
            $out .= '<span class="sr-time-label">Total</span>';
            $out .= '<span class="sr-time-value">' . esc_html( SR_Meta_Boxes::format_duration( $total ) ) . '</span>';
            $out .= '</div>';
        }

        if ( ! empty( $yield ) ) {
            $out .= '<div class="sr-time-item">';
            $out .= '<span class="sr-time-label">Yield</span>';
            $out .= '<span class="sr-time-value">' . esc_html( $yield ) . '</span>';
            $out .= '</div>';
        }

        $out .= '</div>';
        return $out;
    }

    private static function render_ingredients( $post_id ) {
        $ingredients = get_post_meta( $post_id, '_sr_ingredients', true );
        if ( ! is_array( $ingredients ) || empty( $ingredients ) ) {
            return '';
        }

        $out  = '<div class="sr-section sr-ingredients">';
        $out .= '<h2 class="sr-section-title">Ingredients</h2>';
        $out .= '<ul class="sr-ingredients-list">';

        foreach ( $ingredients as $ing ) {
            $qty  = esc_html( $ing['qty'] );
            $unit = esc_html( $ing['unit'] );
            $item = esc_html( $ing['item'] );

            $out .= '<li class="sr-ingredient">';
            if ( $qty ) {
                $out .= '<span class="sr-ing-qty">' . $qty . '</span> ';
            }
            if ( $unit ) {
                $out .= '<span class="sr-ing-unit">' . $unit . '</span> ';
            }
            $out .= '<span class="sr-ing-item">' . $item . '</span>';
            $out .= '</li>';
        }

        $out .= '</ul>';
        $out .= '</div>';
        return $out;
    }
}
