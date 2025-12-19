<?php
/**
 * GeneratePress.
 *
 * Please do not make any edits to this file. All edits should be done in a child theme.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Set our theme version.
define( 'GENERATE_VERSION', '3.6.0' );

if ( ! function_exists( 'generate_setup' ) ) {
	add_action( 'after_setup_theme', 'generate_setup' );
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since 0.1
	 */
	function generate_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'generatepress' );

		// Add theme support for various features.
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'post-formats', array( 'aside', 'image', 'video', 'quote', 'link', 'status' ) );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );

		$color_palette = generate_get_editor_color_palette();

		if ( ! empty( $color_palette ) ) {
			add_theme_support( 'editor-color-palette', $color_palette );
		}

		add_theme_support(
			'custom-logo',
			array(
				'height' => 70,
				'width' => 350,
				'flex-height' => true,
				'flex-width' => true,
			)
		);

		// Register primary menu.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'generatepress' ),
			)
		);

		/**
		 * Set the content width to something large
		 * We set a more accurate width in generate_smart_content_width()
		 */
		global $content_width;
		if ( ! isset( $content_width ) ) {
			$content_width = 1200; /* pixels */
		}

		// Add editor styles to the block editor.
		add_theme_support( 'editor-styles' );

		$editor_styles = apply_filters(
			'generate_editor_styles',
			array(
				'assets/css/admin/block-editor.css',
			)
		);

		add_editor_style( $editor_styles );
	}
}

/**
 * Get all necessary theme files
 */
$theme_dir = get_template_directory();

require $theme_dir . '/inc/theme-functions.php';
require $theme_dir . '/inc/defaults.php';
require $theme_dir . '/inc/class-css.php';
require $theme_dir . '/inc/css-output.php';
require $theme_dir . '/inc/general.php';
require $theme_dir . '/inc/customizer.php';
require $theme_dir . '/inc/markup.php';
require $theme_dir . '/inc/typography.php';
require $theme_dir . '/inc/plugin-compat.php';
require $theme_dir . '/inc/block-editor.php';
require $theme_dir . '/inc/class-typography.php';
require $theme_dir . '/inc/class-typography-migration.php';
require $theme_dir . '/inc/class-html-attributes.php';
require $theme_dir . '/inc/class-theme-update.php';
require $theme_dir . '/inc/class-rest.php';
require $theme_dir . '/inc/deprecated.php';

if ( is_admin() ) {
	require $theme_dir . '/inc/meta-box.php';
	require $theme_dir . '/inc/class-dashboard.php';
}

/**
 * Load our theme structure
 */
require $theme_dir . '/inc/structure/archives.php';
require $theme_dir . '/inc/structure/comments.php';
require $theme_dir . '/inc/structure/featured-images.php';
require $theme_dir . '/inc/structure/footer.php';
require $theme_dir . '/inc/structure/header.php';
require $theme_dir . '/inc/structure/navigation.php';
require $theme_dir . '/inc/structure/post-meta.php';
require $theme_dir . '/inc/structure/sidebars.php';
require $theme_dir . '/inc/structure/search-modal.php';


add_action('template_redirect', function() {
    if ( is_user_logged_in() ) return;

    $url = $_SERVER['REQUEST_URI'];

    if (
        strpos($url, '/welcome') !== false ||
        strpos($url, 'wp-login.php') !== false ||
        is_admin()
    ) {
        return;
    }

    wp_redirect( home_url('/welcome/') );
    exit;
});










// --- AJAX Redeem Handler ---
add_action('wp_ajax_munchi_redeem_giftcard', 'munchi_redeem_giftcard_callback');
add_action('wp_ajax_nopriv_munchi_redeem_giftcard', 'munchi_redeem_giftcard_callback');

function munchi_redeem_giftcard_callback() {

    if (!is_user_logged_in()) {
        wp_send_json_error(['msg' => 'You must be logged in']);
    }

    $user_id     = get_current_user_id();
    $product_id  = intval($_POST['product_id']);
    $variation_id = intval($_POST['variation_id']);
    $price        = floatval($_POST['price']); // EUR

    if (!$product_id || !$variation_id || !$price) {
        wp_send_json_error(['msg' => 'Invalid redeem request']);
    }

    // Convert EUR → wallet amount
    $wallet_cost = $price;

    // Get wallet balance
    $balance = woo_wallet()->wallet->get_wallet_balance($user_id);
    $balance_num = floatval(preg_replace('/[^0-9.]/', '', $balance));

    if ($balance_num < $wallet_cost) {
        wp_send_json_error(['msg' => 'Not enough balance']);
    }

    // Deduct wallet funds
    woo_wallet()->wallet->debit(
        $user_id,
        $wallet_cost,
        sprintf('Redeemed %s (variation #%d)', get_the_title($product_id), $variation_id)
    );

    // Create WooCommerce order
    $order = wc_create_order();

    $order->add_product(
        wc_get_product($variation_id),
        1 // quantity
    );

    $order->set_customer_id($user_id);
    $order->set_address([
        'first_name' => wp_get_current_user()->first_name,
        'last_name'  => wp_get_current_user()->last_name,
        'email'      => wp_get_current_user()->user_email,
    ], 'billing');

    $order->set_payment_method('woo_wallet');
    $order->set_payment_method_title('Munchi Points (Wallet)');
    $order->calculate_totals();
    $order->update_status('processing', 'Munchi gift card redeem.');
    $order->save();

    // Send standard WooCommerce email
    WC()->mailer()->emails['WC_Email_New_Order']->trigger($order->get_id());
    WC()->mailer()->emails['WC_Email_Customer_Processing_Order']->trigger($order->get_id());

    wp_send_json_success([
        'msg' => 'Gift card redeemed!',
        'order_id' => $order->get_id()
    ]);
}





/* -------------------------------------------------------
   MUNCHI — Improved Column (FULL WIDTH IMAGE, NO CROP)
-------------------------------------------------------- */

add_filter('manage_woocommerce_page_wc-orders_columns', function ($columns) {

    $new = [];

    foreach ($columns as $key => $label) {
        $new[$key] = $label;

        if ($key === 'order_number') {
            $new['munchi_info'] = __('Munchi Info', 'munchi');
        }
    }

    return $new;
}, 20);


add_action('manage_woocommerce_page_wc-orders_custom_column', function ($column, $post_id) {

    if ($column !== 'munchi_info') return;

    $order = wc_get_order($post_id);
    if (!$order) {
        echo '<small>No data</small>';
        return;
    }

    foreach ($order->get_items() as $item) {

        $product = $item->get_product();
        if (!$product) continue;

        // IMPORTANT — USE FULL / UNCROPPED IMAGE
        $img_url = wp_get_attachment_image_url($product->get_image_id(), 'full');

        // Full-width image, NEVER cropped
        $img_html = $img_url
            ? '<img src="' . esc_url($img_url) . '" 
                   style="width:80px; height:auto; border-radius:6px; margin-bottom:6px; display:block;" />'
            : '<div style="width:80px;height:80px;background:#eee;border-radius:6px;margin-bottom:6px;"></div>';

        // Product title
        $title = esc_html($item->get_name());

        // Variation (clean text only)
        $variation = '';
        foreach ($item->get_meta_data() as $meta) {
            $key = $meta->key;
            $val = $meta->value;

            if ($key && $key[0] !== '_') {
                $variation .= '<div style="font-size:11px;color:#666;">'
                            . esc_html($key) . ': ' . esc_html($val)
                            . '</div>';
            }
        }

        echo '
        <div style="margin-bottom:12px;">
            ' . $img_html . '
            <div style="font-size:13px;font-weight:600;">' . $title . '</div>
            ' . $variation . '
        </div>';
    }

}, 20, 2);


/**
 * MUNCHI – Add "Add Coupon" column on wc-orders screen
 * Prevents redirects when clicking input
 */

/**
 * 1) Add new column
 */
add_filter( 'manage_woocommerce_page_wc-orders_columns', function( $columns ) {

    $new = [];

    foreach ( $columns as $key => $label ) {
        $new[ $key ] = $label;

        // Insert after "Total"
        if ( 'order_total' === $key ) {
            $new['munchi_coupon'] = __( 'Add Coupon', 'munchi' );
        }
    }

    return $new;
}, 20 );

/**
 * 2) Render column content
 */
add_action( 'manage_woocommerce_page_wc-orders_custom_column', function( $column, $order_id ) {

    if ( 'munchi_coupon' !== $column ) {
        return;
    }

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        echo '<small>No order</small>';
        return;
    }

    $current_code = $order->get_meta( 'code', true );
    $nonce        = wp_create_nonce( 'munchi_save_coupon_code' );
    ?>

    <div class="munchi-coupon-wrapper"
         style="display:flex;flex-direction:column;gap:4px;max-width:160px;"
         onclick="event.stopPropagation();">

        <input
            type="text"
            class="munchi-coupon-input"
            data-order-id="<?php echo esc_attr( $order_id ); ?>"
            value="<?php echo esc_attr( $current_code ); ?>"
            placeholder="Enter code"
            onclick="event.stopPropagation();"
            onfocus="event.stopPropagation();"
            style="width:100%;padding:3px 6px;font-size:11px;"
        />

        <button
            type="button"
            class="button munchi-coupon-save"
            data-order-id="<?php echo esc_attr( $order_id ); ?>"
            data-nonce="<?php echo esc_attr( $nonce ); ?>"
            onclick="event.stopPropagation();"
            style="font-size:11px;padding:2px 6px;"
        >
            Add Code
        </button>

        <span class="munchi-coupon-msg" style="font-size:11px;"></span>
    </div>

    <?php
}, 20, 2 );

/**
 * 3) AJAX handler — save code
 */
add_action( 'wp_ajax_munchi_save_coupon_code', function() {

    if ( ! current_user_can( 'manage_woocommerce' ) ) {
        wp_send_json_error( 'No permission' );
    }

    $order_id = absint( $_POST['order_id'] ?? 0 );
    $code     = sanitize_text_field( wp_unslash( $_POST['code'] ?? '' ) );
    $nonce    = sanitize_text_field( wp_unslash( $_POST['nonce'] ?? '' ) );

    if ( ! wp_verify_nonce( $nonce, 'munchi_save_coupon_code' ) ) {
        wp_send_json_error( 'Security check failed' );
    }

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        wp_send_json_error( 'Order not found' );
    }

    $order->update_meta_data( 'code', $code );
    $order->save();

    wp_send_json_success([
        'order_id' => $order_id,
        'code'     => $code,
    ]);
});

/**
 * 4) JS — AJAX + stop redirects
 */
add_action( 'admin_footer', function() {

    $screen = get_current_screen();
    if ( empty( $screen ) || 'woocommerce_page_wc-orders' !== $screen->id ) {
        return;
    }
?>
<script>
jQuery(function($) {

    /* --------------------------------------------------------
     *  HARD BLOCK WooCommerce row redirect
     *  Prevent order edit redirect when clicking inside
     *  our coupon input or button — capture phase block
     * -------------------------------------------------------- */

    const blockEvents = ['click','mousedown','mouseup','dblclick','touchstart'];
    blockEvents.forEach(ev => {
        document.addEventListener(ev, function(e) {

            // If the click is anywhere inside our wrapper — block it
            if (e.target.closest('.munchi-coupon-wrapper')) {
                e.stopImmediatePropagation();
                e.preventDefault();
                return false;
            }

        }, true); // <-- CAPTURE PHASE = TRUE (critical)
    });


    /* --------------------------------------------------------
     * AJAX SAVE HANDLER
     * -------------------------------------------------------- */

    $(document).on('click', '.munchi-coupon-save', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var $btn    = $(this);
        var $wrap   = $btn.closest('.munchi-coupon-wrapper');
        var $input  = $wrap.find('.munchi-coupon-input');
        var $msg    = $wrap.find('.munchi-coupon-msg');
        var orderId = $btn.data('order-id');
        var nonce   = $btn.data('nonce');
        var code    = $.trim($input.val());

        if (!code.length) {
            $msg.text('Enter a code first.').css('color', '#DC2626');
            return;
        }

        $btn.prop('disabled', true).text('Saving...');
        $msg.text('');

        $.post(ajaxurl, {
            action:   'munchi_save_coupon_code',
            order_id: orderId,
            code:     code,
            nonce:    nonce
        }, function(response) {

            $btn.prop('disabled', false).text('Add Code');

            if (response && response.success) {
                $msg.text('Saved!').css('color', '#16A34A');
            } else {
                var err = (response && response.data) ? response.data : 'Error saving code.';
                $msg.text(err).css('color', '#DC2626');
            }

            setTimeout(() => $msg.text(''), 2500);
        });
    });

    /* Save on ENTER */
    $(document).on('keypress', '.munchi-coupon-input', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            e.stopImmediatePropagation();
            $(this).closest('.munchi-coupon-wrapper').find('.munchi-coupon-save').trigger('click');
        }
    });

});
</script>
<?php
});
