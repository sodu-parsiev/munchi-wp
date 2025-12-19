<?php
/**
 * Astra functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Define Constants
 */
define( 'ASTRA_THEME_VERSION', '4.11.2' );
define( 'ASTRA_THEME_SETTINGS', 'astra-settings' );
define( 'ASTRA_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ASTRA_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'ASTRA_THEME_ORG_VERSION', file_exists( ASTRA_THEME_DIR . 'inc/w-org-version.php' ) );

/**
 * Minimum Version requirement of the Astra Pro addon.
 * This constant will be used to display the notice asking user to update the Astra addon to the version defined below.
 */
define( 'ASTRA_EXT_MIN_VER', '4.11.1' );

/**
 * Load in-house compatibility.
 */
if ( ASTRA_THEME_ORG_VERSION ) {
    require_once ASTRA_THEME_DIR . 'inc/w-org-version.php';
}

/**
 * Setup helper functions of Astra.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-theme-options.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-theme-strings.php';
require_once ASTRA_THEME_DIR . 'inc/core/common-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-icons.php';

define( 'ASTRA_WEBSITE_BASE_URL', 'https://wpastra.com' );

/**
 * ToDo: Deprecate constants in future versions as they are no longer used in the codebase.
 */
define( 'ASTRA_PRO_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( '/pricing/', 'free-theme', 'dashboard', 'upgrade' ) : 'https://woocommerce.com/products/astra-pro/' );
define( 'ASTRA_PRO_CUSTOMIZER_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( '/pricing/', 'free-theme', 'customizer', 'upgrade' ) : 'https://woocommerce.com/products/astra-pro/' );

/**
 * Update theme
 */
require_once ASTRA_THEME_DIR . 'inc/theme-update/astra-update-functions.php';
require_once ASTRA_THEME_DIR . 'inc/theme-update/class-astra-theme-background-updater.php';

/**
 * Fonts Files
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-font-families.php';
if ( is_admin() ) {
    require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts-data.php';
}

require_once ASTRA_THEME_DIR . 'inc/lib/webfont/class-astra-webfont-loader.php';
require_once ASTRA_THEME_DIR . 'inc/lib/docs/class-astra-docs-loader.php';
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts.php';

require_once ASTRA_THEME_DIR . 'inc/dynamic-css/custom-menu-old-header.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/container-layouts.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/astra-icons.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-walker-page.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-enqueue-scripts.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-gutenberg-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-wp-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/block-editor-compatibility.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/inline-on-mobile.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/content-background.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/dark-mode.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-dynamic-css.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-global-palette.php';

// Enable NPS Survey only if the starter templates version is < 4.3.7 or > 4.4.4 to prevent fatal error.
if ( ! defined( 'ASTRA_SITES_VER' ) || version_compare( ASTRA_SITES_VER, '4.3.7', '<' ) || version_compare( ASTRA_SITES_VER, '4.4.4', '>' ) ) {
    // NPS Survey Integration
    require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-notice.php';
    require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-survey.php';
}

/**
 * Custom template tags for this theme.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-attr.php';
require_once ASTRA_THEME_DIR . 'inc/template-tags.php';

require_once ASTRA_THEME_DIR . 'inc/widgets.php';
require_once ASTRA_THEME_DIR . 'inc/core/theme-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/admin-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/sidebar-manager.php';

/**
 * Markup Functions
 */
require_once ASTRA_THEME_DIR . 'inc/markup-extras.php';
require_once ASTRA_THEME_DIR . 'inc/extras.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog-config.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog.php';
require_once ASTRA_THEME_DIR . 'inc/blog/single-blog.php';

/**
 * Markup Files
 */
require_once ASTRA_THEME_DIR . 'inc/template-parts.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-loop.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-mobile-header.php';

/**
 * Functions and definitions.
 */
require_once ASTRA_THEME_DIR . 'inc/class-astra-after-setup-theme.php';

// Required files.
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-helper.php';

require_once ASTRA_THEME_DIR . 'inc/schema/class-astra-schema.php';

/* Setup API */
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-api-init.php';

if ( is_admin() ) {
    /**
     * Admin Menu Settings
     */
    require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-settings.php';
    require_once ASTRA_THEME_DIR . 'admin/class-astra-admin-loader.php';
    require_once ASTRA_THEME_DIR . 'inc/lib/astra-notices/class-astra-notices.php';
}

/**
 * Metabox additions.
 */
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-boxes.php';

require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-box-operations.php';

/**
 * Customizer additions.
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-customizer.php';

/**
 * Astra Modules.
 */
require_once ASTRA_THEME_DIR . 'inc/modules/posts-structures/class-astra-post-structures.php';
require_once ASTRA_THEME_DIR . 'inc/modules/related-posts/class-astra-related-posts.php';

/**
 * Compatibility
 */
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gutenberg.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-jetpack.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/woocommerce/class-astra-woocommerce.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/edd/class-astra-edd.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/lifterlms/class-astra-lifterlms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/learndash/class-astra-learndash.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bb-ultimate-addon.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-contact-form-7.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-visual-composer.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-site-origin.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gravity-forms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bne-flyout.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-ubermeu.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-divi-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-amp.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-yoast-seo.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/surecart/class-astra-surecart.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-starter-content.php';
require_once ASTRA_THEME_DIR . 'inc/addons/transparent-header/class-astra-ext-transparent-header.php';
require_once ASTRA_THEME_DIR . 'inc/addons/breadcrumbs/class-astra-breadcrumbs.php';
require_once ASTRA_THEME_DIR . 'inc/addons/scroll-to-top/class-astra-scroll-to-top.php';
require_once ASTRA_THEME_DIR . 'inc/addons/heading-colors/class-astra-heading-colors.php';
require_once ASTRA_THEME_DIR . 'inc/builder/class-astra-builder-loader.php';

// Elementor Compatibility requires PHP 5.4 for namespaces.
if ( version_compare( PHP_VERSION, '5.4', '>=' ) ) {
    require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor.php';
    require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor-pro.php';
    require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-web-stories.php';
}

// Beaver Themer compatibility requires PHP 5.3 for anonymous functions.
if ( version_compare( PHP_VERSION, '5.3', '>=' ) ) {
    require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-themer.php';
}

require_once ASTRA_THEME_DIR . 'inc/core/markup/class-astra-markup.php';

/**
 * Load deprecated functions
 */
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-filters.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-functions.php';














add_action('wp_footer', 'custom_floating_top_bar');
function custom_floating_top_bar() {
    ?>
    <style>
        #china-top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #000;
            color: #fff;
            text-align: center;
            padding: 8px 0;
            font-weight: bold;
            font-size: 14px;
            z-index: 99999;
            animation: colorCycle 5s infinite;
        }

        @keyframes colorCycle {
            0%   { color: #fff; }
            25%  { color: #14b66c; }
            50%  { color: #f5b942; }
            75%  { color: #ff4747; }
            100% { color: #fff; }
        }

        body {
            padding-top: 40px; /* Prevent overlap */
        }
    </style>
    <div id="china-top-bar">BUY 1:1 DIRECTLY FROM CHINA SUPPLIERS</div>
    <?php
}


add_filter('woocommerce_sale_flash', 'custom_replace_sale_badge_with_percentage', 20, 3);
function custom_replace_sale_badge_with_percentage($html, $post, $product) {
    if ($product->is_type('variable')) return $html;

    $regular_price = (float) $product->get_regular_price();
    $sale_price = (float) $product->get_sale_price();

    if ($regular_price && $sale_price) {
        $percentage = round(100 - ($sale_price / $regular_price * 100));
        return '<span class="onsale">-' . $percentage . '%</span>';
    }

    return $html;
}




/**
 * Front‑end WooCommerce product submission – paste in (child) theme’s functions.php
 *
 * 2025‑06‑12 – stable release
 *   • Variable product builder (sizes, EU, Ship‑with‑box, custom attribute)
 *   • Publisher can create categories on the fly
 *   • Works on mobile (17 px inputs prevent iOS zoom)
 *   • Dynamic gallery UI – “Lägg till extra bild” to append file inputs, ✕ to remove
 *   • Restores original, reliable gallery upload loop (media_handle_upload)
 *   • PRG redirect + cookie hash to avoid duplicate inserts on refresh
 */

if ( ! class_exists( 'WooCommerce' ) ) {
    return; // abort if WC inactive
}

/* ------------------------------------------------------------------------- */
/* Shortcode + automatic /add-product page                                   */
/* ------------------------------------------------------------------------- */
add_shortcode( 'custom_add_product_form', 'capf_render_form' );
add_action( 'init', static function () {
    if ( ! get_page_by_path( 'add-product' ) ) {
        wp_insert_post( [
            'post_title'   => 'Add Product',
            'post_name'    => 'add-product',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[custom_add_product_form]',
        ] );
    }
} );

/* ------------------------------------------------------------------------- */
/* Helper functions                                                          */
/* ------------------------------------------------------------------------- */
/** Strip everything but digits/., return float string WooCommerce accepts. */
function capf_parse_price( $raw ): string {
    return (string) floatval( preg_replace( '/[^0-9.,]/', '', (string) $raw ) );
}

/** Build cartesian product from attribute arrays. */
function capf_combinations( array $map ): array {
    $result = [ [] ];
    foreach ( $map as $slug => $values ) {
        if ( empty( $values ) ) { continue; }
        $append = [];
        foreach ( $result as $combo ) {
            foreach ( $values as $val ) {
                $append[] = $combo + [ $slug => $val ];
            }
        }
        $result = $append;
    }
    return $result;
}

/* ------------------------------------------------------------------------- */
/* Main render + processing                                                  */
/* ------------------------------------------------------------------------- */
function capf_render_form() {

    /* ================================================= PROCESS SUBMIT */
    if ( isset( $_POST['submit_product'] ) && wp_verify_nonce( $_POST['capf_nonce'] ?? '', 'capf_add_product' ) ) {
        if ( ! isset( $_COOKIE['dachri_auth'] ) || '1' !== $_COOKIE['dachri_auth'] ) {
            wp_die( 'Ingen behörighet.' );
        }

        // Ensure media libs are loaded in front‑end context
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $name         = sanitize_text_field( $_POST['product_name'] );
        $link         = esc_url_raw( $_POST['product_link'] );
        $instructions = sanitize_textarea_field( $_POST['instructions'] );
        $yupoo        = esc_url_raw( $_POST['yupoo_link'] );
        $price_real   = capf_parse_price( $_POST['price_real'] );
        $price_rep    = capf_parse_price( $_POST['price_rep'] );

        /* ---------- categories ---------- */
        $cats = array_map( 'intval', (array) ( $_POST['product_categories'] ?? [] ) );
        if ( ! empty( $_POST['new_category'] ) ) {
            $new_cat_name = sanitize_text_field( $_POST['new_category'] );
            $term         = wp_insert_term( $new_cat_name, 'product_cat' );
            if ( is_wp_error( $term ) && 'term_exists' === $term->get_error_code() ) {
                $term_id = (int) $term->get_error_data();
            } elseif ( ! is_wp_error( $term ) ) {
                $term_id = (int) $term['term_id'];
            }
            if ( ! empty( $term_id ) ) { $cats[] = $term_id; }
        }

        /* ---------- attributes ---------- */
        $sizes        = array_map( 'sanitize_text_field', (array) ( $_POST['product_sizes'] ?? [] ) );
        $eu_sizes     = array_map( 'sanitize_text_field', (array) ( $_POST['product_eu_sizes'] ?? [] ) );
        $ship_box     = ! empty( $_POST['ship_with_box'] ) ? [ 'Ship with box' ] : [];

        $custom_slug   = '';
        $custom_values = [];
        if ( ! empty( $_POST['custom_attribute_name'] ) && ! empty( $_POST['custom_attribute_values'] ) ) {
            $custom_slug   = sanitize_title( wp_unslash( $_POST['custom_attribute_name'] ) );
            $raw_vals      = explode( ',', wp_unslash( $_POST['custom_attribute_values'] ) );
            $custom_values = array_filter( array_map( 'sanitize_text_field', $raw_vals ) );
        }

        /* ---------- duplicate guard (cookie hash) ---------- */
        $hash = hash( 'sha256', $name . get_current_user_id() );
        if ( isset( $_COOKIE['capf_hash'] ) && $_COOKIE['capf_hash'] === $hash ) {
            wp_safe_redirect( add_query_arg( 'dup', '1', get_permalink() ) );
            exit;
        }
        setcookie( 'capf_hash', $hash, time() + 300, '/' );

        /* ---------- parent product ---------- */
        $parent_id = wp_insert_post( [
            'post_title'  => $name,
            'post_status' => 'publish',
            'post_type'   => 'product',
        ] );

        if ( $cats ) { wp_set_post_terms( $parent_id, $cats, 'product_cat' ); }

        if ( $price_real ) {
            update_post_meta( $parent_id, '_regular_price', $price_real );
            update_post_meta( $parent_id, '_sale_price', $price_rep ?: $price_real );
            update_post_meta( $parent_id, '_price', $price_rep ?: $price_real );
        } else {
            update_post_meta( $parent_id, '_regular_price', $price_rep );
            update_post_meta( $parent_id, '_price', $price_rep );
        }

        update_post_meta( $parent_id, '_product_link_hidden', $link );
        update_post_meta( $parent_id, '_instructions_hidden', $instructions );
        update_post_meta( $parent_id, '_yupoo_hidden', $yupoo );

        /* ---------- attribute meta + variations ---------- */
        $attrs = [];
        $pos   = 0;
        if ( $sizes ) {
            $attrs['size'] = [ 'name' => 'Size', 'value' => implode( ' | ', $sizes ), 'position' => $pos++, 'is_visible' => 1, 'is_variation' => 1, 'is_taxonomy' => 0 ];
        }
        if ( $eu_sizes ) {
            $attrs['eu'] = [ 'name' => 'EU', 'value' => implode( ' | ', $eu_sizes ), 'position' => $pos++, 'is_visible' => 1, 'is_variation' => 1, 'is_taxonomy' => 0 ];
        }
        if ( $ship_box ) {
            $attrs['packaging'] = [ 'name' => 'Packaging', 'value' => 'Ship with box', 'position' => $pos++, 'is_visible' => 1, 'is_variation' => 1, 'is_taxonomy' => 0 ];
        }
        if ( $custom_values ) {
            $attrs[ $custom_slug ] = [ 'name' => sanitize_text_field( $_POST['custom_attribute_name'] ), 'value' => implode( ' | ', $custom_values ), 'position' => $pos++, 'is_visible' => 1, 'is_variation' => 1, 'is_taxonomy' => 0 ];
        }

        if ( $attrs ) {
            update_post_meta( $parent_id, '_product_attributes', $attrs );
            wp_set_object_terms( $parent_id, 'variable', 'product_type' );

            $combo_map = [ 'size' => $sizes, 'eu' => $eu_sizes, 'packaging' => $ship_box ];
            if ( $custom_values ) { $combo_map[ $custom_slug ] = $custom_values; }
            $combos = capf_combinations( $combo_map ) ?: [ [] ];

            foreach ( $combos as $order => $combo ) {
                $var_id = wp_insert_post( [
                    'post_title'  => $name,
                    'post_parent' => $parent_id,
                    'post_type'   => 'product_variation',
                    'post_status' => 'publish',
                    'menu_order'  => $order,
                ] );
                foreach ( $combo as $slug => $val ) {
                    update_post_meta( $var_id, 'attribute_' . $slug, $val );
                }
                update_post_meta( $var_id, '_regular_price', $price_rep );
                update_post_meta( $var_id, '_price', $price_rep );
            }
        }

        /* ---------- images (thumbnail + gallery) ---------- */
        if ( ! empty( $_FILES['main_image']['name'] ) ) {
            $thumb_id = media_handle_upload( 'main_image', $parent_id );
            if ( ! is_wp_error( $thumb_id ) ) {
                set_post_thumbnail( $parent_id, $thumb_id );
            }
        }

        if ( ! empty( $_FILES['gallery_images']['name'][0] ) ) {
            $gallery_ids = [];
            foreach ( $_FILES['gallery_images']['name'] as $k => $v ) {
                if ( $_FILES['gallery_images']['name'][ $k ] ) {
                    $file = [
                        'name'     => $_FILES['gallery_images']['name'][ $k ],
                        'type'     => $_FILES['gallery_images']['type'][ $k ],
                        'tmp_name' => $_FILES['gallery_images']['tmp_name'][ $k ],
                        'error'    => $_FILES['gallery_images']['error'][ $k ],
                        'size'     => $_FILES['gallery_images']['size'][ $k ],
                    ];
                    $_FILES['capf_temp'] = $file;
                    $gid = media_handle_upload( 'capf_temp', $parent_id );
                    unset( $_FILES['capf_temp'] );
                    if ( ! is_wp_error( $gid ) ) { $gallery_ids[] = $gid; }
                }
            }
            if ( $gallery_ids ) {
                update_post_meta( $parent_id, '_product_image_gallery', implode( ',', $gallery_ids ) );
            }
        }

        /* ---------- redirect to avoid duplicate post on refresh ---------- */
        wp_safe_redirect( add_query_arg( 'added', '1', get_permalink() ) );
        exit;
    }

    /* ================================================= AUTH WALL */
    if ( ! isset( $_COOKIE['dachri_auth'] ) || '1' !== $_COOKIE['dachri_auth'] ) {
        if ( isset( $_POST['dachri_password'] ) && 'dachri' === $_POST['dachri_password'] ) {
            setcookie( 'dachri_auth', '1', time() + 3600, '/' );
            echo '<script>location.reload();</script>';
        }
        return '<form method="post" style="max-width:340px;margin:40px auto;font-family:system-ui">'
             . '<label style="font-weight:600;display:block;margin-bottom:6px">Lösenord</label>'
             . '<input type="password" name="dachri_password" required style="width:100%;padding:8px;font-size:17px;border:1px solid #ccc;border-radius:6px;margin-bottom:12px">'
             . '<button type="submit" style="width:100%;background:#0073aa;color:#fff;border:none;padding:10px 16px;border-radius:6px;font-size:1rem">Logga in</button>'
             . '</form>';
    }

    /* ================================================= RENDER FORM */
    $cats = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false ] );

    ob_start();
    ?>
    <style>
        .capf-card{max-width:560px;margin:24px auto;padding:12px 16px;border:1px solid #e0e0e0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);font-family:system-ui}
        .capf-card h3{margin:18px 0 10px;font-weight:600;font-size:1.05rem}
        .capf-card label{font-size:.9rem;font-weight:500;margin-bottom:4px;display:block}
        .capf-card input[type="text"],.capf-card input[type="url"],.capf-card textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:8px;font-size:17px;line-height:1.4;margin-bottom:12px}
        .capf-card textarea{min-height:80px}
        .capf-chip-grid{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px}
        .capf-chip{display:inline-flex;align-items:center;padding:6px 12px;border:1px solid #ccc;border-radius:18px;font-size:.83rem;cursor:pointer;user-select:none}
        .capf-chip input{margin-right:6px}
        .capf-chip:hover{background:#f7f7f7}
        .capf-btn-small{font-size:.75rem;padding:4px 10px;border:none;border-radius:6px;margin-bottom:6px;cursor:pointer}
        .capf-primary{background:#0073aa;color:#fff;font-size:1rem;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;width:100%}
        @media (hover:hover){.capf-primary:hover{background:#006799}
        /* gallery rows */
        .capf-gallery-row{display:flex;align-items:center;gap:6px;margin-bottom:8px;width:100%;flex-wrap:nowrap;}
        .capf-gallery-row input{flex:1 1 0;min-width:0;font-size:17px;padding:6px;border:1px solid #ccc;border-radius:8px;}
        .capf-gallery-row button{margin-left:6px;padding:4px 8px;border:none;background:#e53e3e;color:#fff;border-radius:6px;font-size:.8rem;cursor:pointer}
    </style>
    <form class="capf-card" method="post" enctype="multipart/form-data">
        <?php wp_nonce_field( 'capf_add_product', 'capf_nonce' ); ?>

        <label>Produkt Namn
            <input type="text" name="product_name" placeholder="Yeezy Slides" required>
        </label>

        <label>Produkt Länk
            <input type="url" name="product_link" placeholder="https://" required>
        </label>

        <label>Köp-instruktioner
            <textarea name="instructions" required></textarea>
        </label>

        <label>Yupoo-länk (frivilligt)
            <input type="url" name="yupoo_link" placeholder="https://">
        </label>

        <label>Produkt pris ÄKTA (valfritt)
            <input type="text" name="price_real" placeholder="1990">
        </label>

        <label>Produkt pris REP
            <input type="text" name="price_rep" placeholder="599" required>
        </label>

        <h3>Kategorier</h3>
        <div class="capf-chip-grid">
            <?php foreach ( $cats as $cat ) : ?>
                <span class="capf-chip"><input type="checkbox" name="product_categories[]" value="<?php echo esc_attr( $cat->term_id ); ?>"> <?php echo esc_html( $cat->name ); ?></span>
            <?php endforeach; ?>
        </div>
        <input type="text" name="new_category" placeholder="Skapa ny kategori (valfritt)" style="margin-bottom:12px;width:100%;padding:8px;border:1px solid #ccc;border-radius:8px;font-size:17px">

        <h3>Storlekar (XS–XXL)</h3>
        <button type="button" class="capf-btn-small" data-target="sizes" data-action="select">Välj alla</button>
        <button type="button" class="capf-btn-small" data-target="sizes" data-action="deselect">Avmarkera</button>
        <div class="capf-chip-grid" id="capf-sizes">
            <?php foreach ( [ 'XS','S','M','L','XL','XXL' ] as $s ) : ?>
                <span class="capf-chip"><input type="checkbox" name="product_sizes[]" value="<?php echo esc_attr( $s ); ?>" checked> <?php echo esc_html( $s ); ?></span>
            <?php endforeach; ?>
        </div>

        <h3>EU Skostorlekar</h3>
        <button type="button" class="capf-btn-small" data-target="eu" data-action="select">Välj alla</button>
        <button type="button" class="capf-btn-small" data-target="eu" data-action="deselect">Avmarkera</button>
        <div class="capf-chip-grid" id="capf-eu">
            <?php foreach ( range( 36, 46 ) as $eu ) : ?>
                <span class="capf-chip"><input type="checkbox" name="product_eu_sizes[]" value="<?php echo esc_attr( $eu ); ?>" checked> <?php echo esc_html( $eu ); ?></span>
            <?php endforeach; ?>
        </div>

        <h3>Övriga varianter</h3>
        <label style="font-weight:normal;margin-bottom:12px"><input type="checkbox" name="ship_with_box" value="1"> Ship with box</label>
        <label>Egen variant namn
            <input type="text" name="custom_attribute_name" placeholder="t.ex. Color">
        </label>
        <label>Värden separerade med komma
            <input type="text" name="custom_attribute_values" placeholder="Red, Blue, Green">
        </label>

        <h3>Bilder</h3>
        <label>Huvudbild
            <input type="file" name="main_image" accept="image/*" required>
        </label>

        <div id="capf-gallery-container">
            <div class="capf-gallery-row">
                <input type="file" name="gallery_images[]" accept="image/*">
            </div>
        </div>
        <button type="button" id="capf-add-image" class="capf-btn-small" style="background:#38a169;color:#fff;">Lägg till extra bild</button>

        <button type="submit" name="submit_product" class="capf-primary" style="margin-top:18px">Publicera Produkt</button>
    </form>

    <script>
        // Select/Deselect all chips
        document.querySelectorAll('.capf-btn-small[data-target]').forEach(btn=>{
            btn.addEventListener('click',()=>{
                const grp=document.getElementById('capf-'+btn.dataset.target);
                if(!grp) return;
                const check=btn.dataset.action==='select';
                grp.querySelectorAll('input[type="checkbox"]').forEach(cb=>cb.checked=check);
            });
        });
        // Chip click toggles checkbox when clicking label text
        document.querySelectorAll('.capf-chip').forEach(chip=>{
            chip.addEventListener('click',e=>{
                if(e.target.tagName.toLowerCase()==='input') return;
                const cb=chip.querySelector('input');
                cb.checked=!cb.checked;
            });
        });
        // Dynamic gallery inputs
        const galleryContainer=document.getElementById('capf-gallery-container');
        document.getElementById('capf-add-image').addEventListener('click',()=>{
            const row=document.createElement('div');
            row.className='capf-gallery-row';
            row.innerHTML='<input type="file" name="gallery_images[]" accept="image/*"><button type="button" aria-label="Ta bort">✕</button>';
            row.querySelector('button').addEventListener('click',()=>row.remove());
            galleryContainer.appendChild(row);
        });
    </script>
    <?php
    return ob_get_clean();
}

add_filter( 'woocommerce_account_menu_items', 'remove_my_account_downloads_tab', 999 );

function remove_my_account_downloads_tab( $items ) {
    unset( $items['downloads'] );
    return $items;
}


/**
 * WooCommerce Sales & Conversion Assets Only
 * Add this code to your theme's functions.php file
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}



/**
 * 4. PRODUCT BENEFITS/FEATURES HIGHLIGHT
 */
function astra_add_product_benefits() {
    global $product;
    
    // Define benefits - customize these for your products
    $benefits = array(
        array('icon' => 'fas fa-gem', 'text' => '1:1 Quality Supplier'),
        array('icon' => 'fas fa-shipping-fast', 'text' => '7-14 Day Free Shipping'),
        array('icon' => 'fas fa-headset', 'text' => '24/7 Customer Support')
    );
    
    ?>
    <div class="product-benefits" style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <h4 style="margin: 0 0 15px 0; font-size: 18px; text-align: center; color: #333;">
            <i class="fas fa-check-circle" style="margin-right: 8px; color: #36ca58;"></i>
            Why Choose This Product?
        </h4>
        <div class="benefits-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
            <?php foreach ($benefits as $benefit): ?>
                <div class="benefit-item" style="font-size: 14px; display: flex; align-items: center; color: #333;">
                    <i class="<?php echo $benefit['icon']; ?>" style="margin-right: 8px; color: #28a745; width: 16px;"></i>
                    <span><?php echo $benefit['text']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
add_action('woocommerce_single_product_summary', 'astra_add_product_benefits', 15);

/**
 * 5. SALE BADGE ENHANCEMENT
 */
function astra_enhanced_sale_badge() {
    global $product;
    
    if ($product->is_on_sale()) {
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
        
        if ($regular_price && $sale_price) {
            $savings = $regular_price - $sale_price;
            $percentage = round(($savings / $regular_price) * 100);
            
            echo '<div class="enhanced-sale-badge" style="background: #fff5f5; border: 2px solid #dc3545; color: #721c24; padding: 12px 15px; border-radius: 8px; display: inline-block; margin: 10px 0; font-weight: bold;">
                <i class="fas fa-fire" style="margin-right: 8px; color: #dc3545;"></i>
                SAVE ' . $percentage . '% - You Save $' . number_format($savings, 2) . '!
            </div>';
        }
    }
}
add_action('woocommerce_single_product_summary', 'astra_enhanced_sale_badge', 12);

/**
 * 6. CUSTOMER REVIEWS HIGHLIGHT
 */
function astra_reviews_highlight() {
    global $product;
    
    $review_count = $product->get_review_count();
    $average_rating = $product->get_average_rating();
    
    if ($review_count > 0) {
        ?>
        <div class="reviews-highlight" style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                <div style="display: flex; align-items: center;">
                    <div class="stars" style="color: #ffc107; font-size: 16px; margin-right: 10px;">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $average_rating) {
                                echo '<i class="fas fa-star"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span style="font-weight: bold; color: #333;">
                        <?php echo number_format($average_rating, 1); ?>/5.0 (<?php echo $review_count; ?> reviews)
                    </span>
                </div>
                <div style="font-size: 12px; color: #28a745; display: flex; align-items: center;">
                    <i class="fas fa-check-circle" style="margin-right: 5px;"></i>
                    <span>Verified Reviews</span>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action('woocommerce_single_product_summary', 'astra_reviews_highlight', 8);

/**
 * 7. LIMITED QUANTITY ALERT
 */
function astra_limited_quantity_alert() {
    global $product;
    
    $stock_quantity = $product->get_stock_quantity();
    
    // Show for products with 10 or fewer items
    if ($stock_quantity !== null && $stock_quantity <= 10 && $stock_quantity > 0) {
        ?>
        <div class="limited-quantity" style="background: #fffbf0; border: 2px solid #ffb74d; padding: 12px; border-radius: 8px; margin: 15px 0; text-align: center;">
            <div style="font-size: 14px; color: #f57c00; font-weight: bold;">
                <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                LIMITED STOCK ALERT
            </div>
            <div style="font-size: 12px; color: #ef6c00; margin-top: 5px;">
                Only <strong><?php echo $stock_quantity; ?></strong> units remaining - Don't miss out!
            </div>
        </div>
        <?php
    }
}
add_action('woocommerce_single_product_summary', 'astra_limited_quantity_alert', 18);


/**
 * 10. PAYMENT SECURITY ICONS
 */
function astra_payment_security() {
    ?>
    <div class="payment-security" style="text-align: center; margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e9ecef;">
        <div style="font-size: 14px; color: #666; margin-bottom: 10px; font-weight: 500;">
            <i class="fas fa-lock" style="margin-right: 8px; color: #28a745;"></i>
            Secure Payment Methods Accepted
        </div>
        <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 10px;">
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-cc-visa" style="margin-right: 5px; color: #1a1f71;"></i>Visa
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-cc-mastercard" style="margin-right: 5px; color: #eb001b;"></i>Mastercard
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-cc-paypal" style="margin-right: 5px; color: #003087;"></i>PayPal
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-apple-pay" style="margin-right: 5px; color: #000;"></i>Apple Pay
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-google-pay" style="margin-right: 5px; color: #4285f4;"></i>Google Pay
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-bitcoin" style="margin-right: 5px; color: #f7931a;"></i>Bitcoin
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fab fa-ethereum" style="margin-right: 5px; color: #627eea;"></i>Ethereum
            </span>
            <span style="padding: 8px 12px; background: white; border-radius: 4px; font-size: 12px; border: 1px solid #ddd; display: flex; align-items: center;">
                <i class="fas fa-credit-card" style="margin-right: 5px; color: #ffb3c7;"></i>Klarna
            </span>
        </div>
    </div>
    <?php
}
add_action('woocommerce_single_product_summary', 'astra_payment_security', 32);