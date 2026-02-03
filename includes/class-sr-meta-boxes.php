<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SR_Meta_Boxes {

    public static function register() {
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
        add_action( 'save_post_recipe', array( __CLASS__, 'save_meta' ), 10, 2 );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
    }

    /**
     * Enqueue admin CSS and JS on recipe edit screens only.
     */
    public static function enqueue_admin_assets( $hook ) {
        global $post_type;
        if ( 'recipe' !== $post_type ) {
            return;
        }
        if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
            return;
        }

        wp_enqueue_style(
            'sr-admin',
            SR_PLUGIN_URL . 'assets/admin/admin.css',
            array(),
            SR_VERSION
        );
        wp_enqueue_script(
            'sr-admin',
            SR_PLUGIN_URL . 'assets/admin/admin.js',
            array( 'jquery', 'jquery-ui-sortable' ),
            SR_VERSION,
            true
        );
    }

    /**
     * Register meta boxes.
     */
    public static function add_meta_boxes() {
        add_meta_box(
            'sr_ingredients',
            'Ingredients',
            array( __CLASS__, 'render_ingredients_box' ),
            'recipe',
            'normal',
            'high'
        );

        add_meta_box(
            'sr_times',
            'Times & Yield',
            array( __CLASS__, 'render_times_box' ),
            'recipe',
            'side',
            'default'
        );

        add_meta_box(
            'sr_notes',
            'Recipe Notes',
            array( __CLASS__, 'render_notes_box' ),
            'recipe',
            'normal',
            'default'
        );
    }

    /* ------------------------------------------------------------------
     * Ingredients meta box
     * ----------------------------------------------------------------*/

    public static function render_ingredients_box( $post ) {
        wp_nonce_field( 'sr_save_meta', 'sr_meta_nonce' );
        $ingredients = get_post_meta( $post->ID, '_sr_ingredients', true );
        if ( ! is_array( $ingredients ) || empty( $ingredients ) ) {
            $ingredients = array( array( 'qty' => '', 'unit' => '', 'item' => '' ) );
        }

        $common_units = array(
            ''       => '—',
            'tsp'    => 'tsp',
            'tbsp'   => 'tbsp',
            'cup'    => 'cup',
            'ml'     => 'ml',
            'l'      => 'l',
            'fl oz'  => 'fl oz',
            'pt'     => 'pt',
            'qt'     => 'qt',
            'gal'    => 'gal',
            'oz'     => 'oz',
            'lb'     => 'lb',
            'g'      => 'g',
            'kg'     => 'kg',
            'pinch'  => 'pinch',
            'dash'   => 'dash',
            'piece'  => 'piece',
            'slice'  => 'slice',
            'can'    => 'can',
            'bunch'  => 'bunch',
            'sprig'  => 'sprig',
            'clove'  => 'clove',
            'head'   => 'head',
            'stalk'  => 'stalk',
        );
        ?>
        <div id="sr-ingredients-wrapper">
            <table class="sr-ingredients-table widefat">
                <thead>
                    <tr>
                        <th class="sr-col-sort"></th>
                        <th class="sr-col-qty">Qty</th>
                        <th class="sr-col-unit">Unit</th>
                        <th class="sr-col-item">Ingredient</th>
                        <th class="sr-col-remove"></th>
                    </tr>
                </thead>
                <tbody id="sr-ingredients-body">
                    <?php foreach ( $ingredients as $i => $ing ) : ?>
                    <tr class="sr-ingredient-row">
                        <td class="sr-col-sort"><span class="dashicons dashicons-menu sr-drag-handle" title="Drag to reorder"></span></td>
                        <td class="sr-col-qty">
                            <input type="text" name="sr_ingredients[<?php echo (int) $i; ?>][qty]"
                                   value="<?php echo esc_attr( $ing['qty'] ); ?>"
                                   placeholder="e.g. 1½" class="sr-input-qty" />
                        </td>
                        <td class="sr-col-unit">
                            <select name="sr_ingredients[<?php echo (int) $i; ?>][unit]" class="sr-input-unit">
                                <?php foreach ( $common_units as $val => $label ) : ?>
                                    <option value="<?php echo esc_attr( $val ); ?>"
                                        <?php selected( isset( $ing['unit'] ) ? $ing['unit'] : '', $val ); ?>>
                                        <?php echo esc_html( $label ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="sr-col-item">
                            <input type="text" name="sr_ingredients[<?php echo (int) $i; ?>][item]"
                                   value="<?php echo esc_attr( $ing['item'] ); ?>"
                                   placeholder="e.g. all-purpose flour" class="sr-input-item" />
                        </td>
                        <td class="sr-col-remove">
                            <button type="button" class="button sr-remove-ingredient" title="Remove">&times;</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>
                <button type="button" class="button" id="sr-add-ingredient">+ Add Ingredient</button>
            </p>
        </div>

        <!-- Hidden template row for JS cloning -->
        <script type="text/html" id="sr-ingredient-template">
            <tr class="sr-ingredient-row">
                <td class="sr-col-sort"><span class="dashicons dashicons-menu sr-drag-handle" title="Drag to reorder"></span></td>
                <td class="sr-col-qty">
                    <input type="text" name="sr_ingredients[{{INDEX}}][qty]" value="" placeholder="e.g. 1½" class="sr-input-qty" />
                </td>
                <td class="sr-col-unit">
                    <select name="sr_ingredients[{{INDEX}}][unit]" class="sr-input-unit">
                        <?php foreach ( $common_units as $val => $label ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td class="sr-col-item">
                    <input type="text" name="sr_ingredients[{{INDEX}}][item]" value="" placeholder="e.g. all-purpose flour" class="sr-input-item" />
                </td>
                <td class="sr-col-remove">
                    <button type="button" class="button sr-remove-ingredient" title="Remove">&times;</button>
                </td>
            </tr>
        </script>
        <?php
    }

    /* ------------------------------------------------------------------
     * Times & Yield meta box
     * ----------------------------------------------------------------*/

    public static function render_times_box( $post ) {
        $prep   = get_post_meta( $post->ID, '_sr_prep_time', true );
        $cook   = get_post_meta( $post->ID, '_sr_cook_time', true );
        $addl   = get_post_meta( $post->ID, '_sr_additional_time', true );
        $addl_l = get_post_meta( $post->ID, '_sr_additional_time_label', true );
        $yield  = get_post_meta( $post->ID, '_sr_yield', true );

        $total = (int) $prep + (int) $cook + (int) $addl;
        ?>
        <p>
            <label for="sr_prep_time"><strong>Prep Time</strong> (minutes)</label><br />
            <input type="number" id="sr_prep_time" name="sr_prep_time"
                   value="<?php echo esc_attr( $prep ); ?>" min="0" step="1" class="sr-time-input" />
        </p>
        <p>
            <label for="sr_cook_time"><strong>Cook Time</strong> (minutes)</label><br />
            <input type="number" id="sr_cook_time" name="sr_cook_time"
                   value="<?php echo esc_attr( $cook ); ?>" min="0" step="1" class="sr-time-input" />
        </p>
        <p>
            <label for="sr_additional_time_label"><strong>Additional Time Label</strong></label><br />
            <input type="text" id="sr_additional_time_label" name="sr_additional_time_label"
                   value="<?php echo esc_attr( $addl_l ); ?>" placeholder="e.g. Rest, Rise, Chill" class="widefat" />
        </p>
        <p>
            <label for="sr_additional_time"><strong>Additional Time</strong> (minutes)</label><br />
            <input type="number" id="sr_additional_time" name="sr_additional_time"
                   value="<?php echo esc_attr( $addl ); ?>" min="0" step="1" class="sr-time-input" />
        </p>
        <hr />
        <p>
            <strong>Total Time:</strong>
            <span id="sr-total-time"><?php echo esc_html( self::format_duration( $total ) ); ?></span>
        </p>
        <hr />
        <p>
            <label for="sr_yield"><strong>Yield / Servings</strong></label><br />
            <input type="text" id="sr_yield" name="sr_yield"
                   value="<?php echo esc_attr( $yield ); ?>" placeholder="e.g. 4 servings, 1 loaf" class="widefat" />
        </p>
        <?php
    }

    /* ------------------------------------------------------------------
     * Notes meta box
     * ----------------------------------------------------------------*/

    public static function render_notes_box( $post ) {
        $notes = get_post_meta( $post->ID, '_sr_notes', true );
        ?>
        <textarea name="sr_notes" rows="5" class="widefat" placeholder="Tips, variations, storage instructions…"><?php echo esc_textarea( $notes ); ?></textarea>
        <?php
    }

    /* ------------------------------------------------------------------
     * Save
     * ----------------------------------------------------------------*/

    public static function save_meta( $post_id, $post ) {
        // Verify nonce.
        if ( ! isset( $_POST['sr_meta_nonce'] ) || ! wp_verify_nonce( $_POST['sr_meta_nonce'], 'sr_save_meta' ) ) {
            return;
        }
        // Don't save on autosave.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        // Check permissions.
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // --- Ingredients ---
        $raw = isset( $_POST['sr_ingredients'] ) ? $_POST['sr_ingredients'] : array();
        $clean = array();
        if ( is_array( $raw ) ) {
            foreach ( $raw as $row ) {
                $qty  = isset( $row['qty'] )  ? sanitize_text_field( $row['qty'] )  : '';
                $unit = isset( $row['unit'] ) ? sanitize_text_field( $row['unit'] ) : '';
                $item = isset( $row['item'] ) ? sanitize_text_field( $row['item'] ) : '';
                // Keep the row only if at least the item name is filled in.
                if ( '' !== $item ) {
                    $clean[] = array( 'qty' => $qty, 'unit' => $unit, 'item' => $item );
                }
            }
        }
        update_post_meta( $post_id, '_sr_ingredients', $clean );

        // --- Times ---
        $prep = isset( $_POST['sr_prep_time'] ) ? absint( $_POST['sr_prep_time'] ) : 0;
        $cook = isset( $_POST['sr_cook_time'] ) ? absint( $_POST['sr_cook_time'] ) : 0;
        $addl = isset( $_POST['sr_additional_time'] ) ? absint( $_POST['sr_additional_time'] ) : 0;

        update_post_meta( $post_id, '_sr_prep_time', $prep );
        update_post_meta( $post_id, '_sr_cook_time', $cook );
        update_post_meta( $post_id, '_sr_additional_time', $addl );
        update_post_meta( $post_id, '_sr_additional_time_label',
            isset( $_POST['sr_additional_time_label'] ) ? sanitize_text_field( $_POST['sr_additional_time_label'] ) : '' );

        // --- Yield ---
        update_post_meta( $post_id, '_sr_yield',
            isset( $_POST['sr_yield'] ) ? sanitize_text_field( $_POST['sr_yield'] ) : '' );

        // --- Notes ---
        update_post_meta( $post_id, '_sr_notes',
            isset( $_POST['sr_notes'] ) ? sanitize_textarea_field( $_POST['sr_notes'] ) : '' );
    }

    /* ------------------------------------------------------------------
     * Helpers
     * ----------------------------------------------------------------*/

    /**
     * Format a duration in minutes as a human-readable string.
     */
    public static function format_duration( $minutes ) {
        $minutes = (int) $minutes;
        if ( $minutes <= 0 ) {
            return '—';
        }
        $h = floor( $minutes / 60 );
        $m = $minutes % 60;
        $parts = array();
        if ( $h > 0 ) {
            $parts[] = $h . 'h';
        }
        if ( $m > 0 ) {
            $parts[] = $m . 'min';
        }
        return implode( ' ', $parts );
    }
}
