<?php

namespace HD\Integration\WooCommerce;

use HD\Utilities\Traits\Singleton;
use Random\RandomException;

\defined( 'ABSPATH' ) || die;

require __DIR__ . '/hooks.php';

/**
 * WooCommerce Plugin
 *
 * @author   Gaudev
 */
final class WooCommerce {
    use Singleton;

    /* ---------- TRANSIENT & META KEYS ----------------------------------- */

    private const KEY_OTP = 'wc_loginotp_%d';     // hash (OTP)
    private const KEY_ATTEMPT = 'wc_loginotp_try_%d'; // int
    private const META_LASTSEND = '_wc_otp_last_send';  // timestamp
    private const META_TOKEN = '_wc_otp_dnc_token';  // random

    /* ---------- CONFIG -------------------------------------------------- */

    public const OTP_DIGITS = 6;
    public const OTP_LIFETIME = 4 * MINUTE_IN_SECONDS; // 4 minutes (transient and form)
    public const RESEND_INTERVAL = 4 * MINUTE_IN_SECONDS; // 4 minutes (cool-down email)
    public const COOKIE_LIFETIME = DAY_IN_SECONDS; // 1 day
    public const MAX_ATTEMPTS = 5;
    public const ACTION_VALIDATE = '_wc_otp_validate';

    /* ---------- CONSTRUCT ----------------------------------------------- */

    private function init(): void {
        //-----------------------------------------------------------------
        // Setup
        //-----------------------------------------------------------------

        add_action( 'widgets_init', [ $this, 'unregisterDefaultWidgets' ], 33 );
        add_action( 'widgets_init', [ $this, 'registerWidgets' ], 34 );
        add_action( 'after_setup_theme', [ $this, 'afterSetupTheme' ], 33 );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueueAssets' ], 98 );

        add_filter( 'wp_theme_json_data_theme', [ $this, 'jsonDataTheme' ] );

        //-----------------------------------------------------------------
        // Custom Hooks
        //-----------------------------------------------------------------

        // Remove header from the WooCommerce administrator panel
        add_action( 'admin_head', static function () {
            echo '<style>#wpadminbar ~ #wpbody { margin-top: 0 !important; }.woocommerce-layout__header { display: none !important; }</style>';
        } );

        add_filter( 'woocommerce_defer_transactional_emails', '__return_true' );
        add_filter( 'woocommerce_product_get_rating_html', [ $this, 'getRatingHtml' ], 10, 3 );
        add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
        add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );
        add_filter( 'woocommerce_product_brands_output', '__return_empty_string' );
        add_filter( 'woocommerce_add_to_cart_fragments', [ $this, 'cartFragment' ], 11, 1 );
        add_filter( 'woocommerce_widget_cart_item_quantity', [ $this, 'wc_mini_cart_item_quantity' ], 10, 3 );
        add_filter( 'wc_add_to_cart_message_html', '__return_false' );
        add_filter( 'woocommerce_variable_price_html', [ $this, 'custom_variable_price_html' ], 10, 2 );
        // add_filter('woocommerce_add_to_cart_validation', function ($passed, $product_id, $quantity, $variation_id = 0, $cart_item_data = []) {
        //     if ( $passed && isset($_POST['book_now']) && function_exists('WC') && WC()->cart ) {
        //         WC()->cart->empty_cart(); 
        //     }
        //     return $passed;
        // }, 10, 5);
        // add_filter('woocommerce_add_to_cart_quantity', function ($qty, $product_id) {
        //     if ( isset($_POST['book_now']) ) {
        //         return 1;
        //     }
        //     return $qty;
        // }, 10, 2);
        // add_filter('woocommerce_is_sold_individually', function ($sold_individually, $product) {
        //     return true;
        // }, 10, 2);
        // add_filter('woocommerce_add_to_cart_redirect', function ($url) {
        //     if ( isset($_POST['book_now']) ) {
        //         return wc_get_cart_url(); 
        //     }
        //     return $url;
        // });
        // Ẩn component selector số lượng trong Cart Blocks
    


        add_action( 'wp_ajax_update_mini_cart_qty', [ $this, 'wc_ajax_update_mini_cart_qty' ] );
        add_action( 'wp_ajax_nopriv_update_mini_cart_qty', [ $this, 'wc_ajax_update_mini_cart_qty' ] );

        // woocommerce_before_shop_loop
        add_action( 'woocommerce_before_shop_loop', static function () {
            echo '<div class="woocommerce-shop-info">';
        }, 19 );

        // woocommerce_before_shop_loop
        add_action( 'woocommerce_before_shop_loop', static function () {
            echo '</div>';
        }, 31 );

        // woocommerce_before_shop_loop_item_title
        add_action( 'woocommerce_before_shop_loop_item_title', static function () {
            echo '<span class="thumb wc-thumb">';
        }, 9 );

        add_action( 'woocommerce_before_shop_loop_item_title', static function () {
            echo '</span>';
        }, 11 );

        //remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
        remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
        remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
        remove_action( 'woocommerce_widget_shopping_cart_total', 'woocommerce_widget_shopping_cart_subtotal', 10 );
        remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
        remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
        remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
        remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
        remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

        add_action( 'woocommerce_before_shop_loop_item', [ $this, 'wc_template_loop_product_link_open' ], 10 );
        add_action( 'wp_loaded', [ $this, 'process_otp_login' ], 20 );
        add_action( 'wp_loaded', [ $this, 'validate_otp_login' ], 21 );

        // add_action( 'woocommerce_after_shop_loop_item', static function () {
        //     echo '<div class="wc-loop-product__buttons buttons-wrap">';
        // }, 8 );
        // add_action( 'woocommerce_after_shop_loop_item', [ $this, 'wc_template_loop_product_wishlist_button' ], 9 );
        // add_action( 'woocommerce_after_shop_loop_item', static function () {
        //     echo '</div>';
        // }, 999 );

        add_action( 'hdwc_woocommerce_checkout_payment', 'woocommerce_checkout_payment', 20 );

        /** Custom xxx */

        add_action( 'wp_enqueue_scripts', static function () {
            if ( function_exists( 'is_woocommerce' ) ) {
                wp_enqueue_script( 'jquery' );
                wp_enqueue_script( 'wc-add-to-cart-variation' );
            }

            wp_add_inline_script( 'jquery', 'window.wc_checkout_url = "' . esc_js( wc_get_checkout_url() ) . '";', 'after' );

            $inline = <<<'JS'
(function($){
    // --- myCRED ---
  function ensureMycredSafe(){
    if (typeof window.mycred_variable_rewards === 'undefined') {
      window.mycred_variable_rewards = {};
    }
    if (typeof window.call_rewards_points === 'function' && !window.__mycred_call_rewards_patched){
      var _orig = window.call_rewards_points;
      window.call_rewards_points = function(){
        if (typeof window.mycred_variable_rewards === 'undefined') return;
        try { return _orig.apply(this, arguments); }
        catch(e){ console.warn('[myCRED] call_rewards_points guarded:', e); }
      };
      window.__mycred_call_rewards_patched = true;
    }
  }
  
    function ensureBuyNowInput($root){
      $root.find('form.cart').each(function(){
      var $f = $(this);
      
      var isVariation = $f.hasClass('variations_form') || $f.find('.variations select').length;
      if (isVariation) return;
      
      if ($f.find('input[name="buy_now_product_id"]').length) return;
      
      var pid = $f.data('product_id')
             || $f.find('input[name="add-to-cart"]').val()
             || $f.find('button[name="add-to-cart"]').val()
             || $f.find('input[name="product_id"]').val()
             || $f.closest('[data-product_id]').data('product_id');

      if (pid) {
        $('<input>', {
          type: 'hidden',
          name: 'buy_now_product_id',
          value: pid
        }).appendTo($f);
      }
    });
  }
  
  // ---- init variation form ----
  function initVariationsIn($root){
    var $forms = $root.find('form.variations_form').not('.qv-variations-initialized');
    if(!$forms.length) {
      ensureBuyNowInput($root);
      return;
    }

    $forms.each(function(){
      var $f = $(this);
      
      var $scope = $('.mfp-content').length ? $('.mfp-content') : $f;
      var $priceTarget = $scope.find('.product-detail .single-price');

      // Fallback
      if (!$priceTarget.length) {
        $priceTarget = $scope.find('.single-price, .summary .price, .product .summary .price').first();
      }
      
      if ($priceTarget.length && !$f.data('base-price-html')) {
        $f.data('base-price-html', $priceTarget.html());
      }

      // ----- re-init variation & swatches -----
      $f.removeData('product_variations');
      if (typeof $f.wc_variation_form === 'function') {
        $f.wc_variation_form();
      }
      $f.addClass('qv-variations-initialized');
      
      $f.off('found_variation.qv hide_variation.qv reset_data.qv');
      
      $f.on('found_variation.qv', function(e, variation){
          ensureMycredSafe();
        if ($priceTarget.length && variation && typeof variation.price_html !== 'undefined' && variation.price_html !== '') {
          $priceTarget.html(variation.price_html);
        }
      });
      
      $f.on('hide_variation.qv reset_data.qv', function(){
        var base = $f.data('base-price-html');
        if ($priceTarget.length && typeof base !== 'undefined') {
          $priceTarget.html(base);
        }
      });
      
      ensureMycredSafe();
      $f.find('.variations select').trigger('change');
    });
    
    ensureBuyNowInput($root);
  }

  // ---- AJAX quick view ----
  $(document).ajaxComplete(function(e, xhr, settings){
    var s = settings || {};
    var data = (typeof s.data === 'string') ? s.data : '';
    var isAdminAjax = s.url && s.url.indexOf('admin-ajax.php') !== -1;
    var isQuickView  = data && (data.indexOf('action=wqv_popup_content') !== -1 || data.indexOf('action=wqv_quick_view') !== -1);
    if (isAdminAjax && isQuickView){
      setTimeout(function(){
          ensureMycredSafe();
        initVariationsIn($('.mfp-content'));
        ensureBuyNowInput($('.mfp-content'));
      }, 0);
      setTimeout(function(){
          ensureMycredSafe();
        initVariationsIn($('.mfp-content'));
        ensureBuyNowInput($('.mfp-content'));
      }, 100);
      setTimeout(function(){
          ensureMycredSafe();
        initVariationsIn($('.mfp-content'));
        ensureBuyNowInput($('.mfp-content'));
      }, 300);
    }
  });

  // ---- Magnific Popup events ----
  $(document).on('mfpOpen mfpContentAdded mfpAjaxContentAdded', function(){
      ensureMycredSafe();
    initVariationsIn($('.mfp-content'));
    ensureBuyNowInput($('.mfp-content'));
  });

  // ---- Click Quick View ----
  $(document).on('click', '.sp-wqv-view-button', function(){
    setTimeout(function(){
        ensureMycredSafe();
      initVariationsIn($('.mfp-content'));
      ensureBuyNowInput($('.mfp-content'));
    }, 50);
    setTimeout(function(){
        ensureMycredSafe();
      initVariationsIn($('.mfp-content'));
      ensureBuyNowInput($('.mfp-content'));
    }, 200);
  });

  // ---- Fallback ----
  try {
    var mo = new MutationObserver(function(muts){
      muts.forEach(function(m){
        $(m.addedNodes).each(function(){
          var $n = $(this);
          if ($n.find){
              ensureMycredSafe();
            if ($n.find('form.variations_form').length){
              initVariationsIn($n);
            }
            ensureBuyNowInput($n);
          }
        });
      });
    });
    mo.observe(document.body, {childList:true, subtree:true});
  } catch(e){}
  
  $(function(){
      ensureMycredSafe();
    ensureBuyNowInput($(document));
  });

})(jQuery);
JS;

            wp_add_inline_script( 'jquery', $inline, 'after' );
        }, 101 );

    }

    /* ---------- PUBLIC -------------------------------------------------- */

    /**
     * @param $theme_json
     *
     * @return mixed
     */
    public function jsonDataTheme( $theme_json ): mixed {
        $new_data = [
                'version'  => 1,
                'settings' => [
                        'typography' => [
                                'fontFamilies' => [
                                        'theme' => [],
                                ],
                        ],
                ],
        ];
        $theme_json->update_with( $new_data );

        return $theme_json;
    }

    /**
     * Registers a WP_Widget widget
     *
     * @return void
     */
    public function registerWidgets(): void {
        $widgets_dir = INC_PATH . 'Integration/WooCommerce/Widgets';
        $FQN         = '\\HD\\Integration\\WooCommerce\\Widgets\\';

        \HD_Helper::createDirectory( $widgets_dir );
        \HD_Helper::FQNLoad( $widgets_dir, false, true, $FQN, true );
    }

    /**
     * Unregister a WP_Widget widget
     *
     * @return void
     */
    public function unregisterDefaultWidgets(): void {
        unregister_widget( 'WC_Widget_Product_Search' );
        unregister_widget( 'WC_Widget_Products' );
    }

    /**
     * @return void
     */
    public function enqueueAssets(): void {
        \HD_Asset::enqueueStyle( 'hdwc-css', ASSETS_URL . 'css/components/woocommerce.css', [ 'index-css' ], \HD_Helper::version() );
        \HD_Asset::enqueueScript( 'hdwc-js', ASSETS_URL . 'js/components/woocommerce.js', [
                'jquery-core',
                'index-js'
        ], \HD_Helper::version(), true, [ 'module', 'defer' ] );
    }

    /**
     * @return void
     */
    public function afterSetupTheme(): void {
        // Add support for WC features.
        //add_theme_support( 'wc-product-gallery-zoom' );
        //add_theme_support( 'wc-product-gallery-lightbox' );
        //add_theme_support( 'wc-product-gallery-slider' );

        add_theme_support( 'woocommerce' );
    }

    /**
     * Cart Fragments, ensure cart contents update when products are added to the cart via AJAX
     *
     * @param array $fragments Fragments to refresh via AJAX.
     *
     * @return array            Fragments to refresh via AJAX
     */
    public function cartFragment( array $fragments ): array {
        ob_start();
        echo '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
        $fragments['.cart-count'] = ob_get_clean();

        ob_start(); ?>
<div class="mini-cart-dropdown">
    <?php woocommerce_mini_cart(); ?>
</div>
<?php
        $fragments['div.mini-cart-dropdown'] = ob_get_clean();

        return $fragments;
    }

    /**
     * @param $content
     * @param $cart_item
     * @param $cart_item_key
     *
     * @return void
     */
    public function wc_mini_cart_item_quantity( $content, $cart_item, $cart_item_key ): void {
        $_product      = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
        $product_price = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );

        ?>
<div class="quantity">
    <span class="price"><?= number_format_i18n( $cart_item['quantity'] ) . ' x ' . $product_price ?></span>
    <div class="qty-control">
        <button class="minus" type="button">-</button>
        <input type="number" class="qty" name="qty" value="<?php echo $cart_item['quantity']; ?>" min="1" />
        <button class="plus" type="button">+</button>
    </div>
</div>
<?php
    }

    /**
     * @param $price_html
     * @param $product
     *
     * @return string
     */
    public function custom_variable_price_html( $price_html, $product ): string {
        $variation = $this->_get_default_or_min_variation_in_stock( $product );

        if ( ! $variation ) {
            return '<span class="out-of-stock block">' . __( 'Hết hàng', TEXT_DOMAIN ) . '</span>';
        }

        if ( $variation->is_on_sale() ) {
            return wc_format_sale_price(
                           wc_price( $variation->get_regular_price() ),
                           wc_price( $variation->get_sale_price() )
                   ) . $product->get_price_suffix();
        }

        return wc_price( $variation->get_price() ) . $product->get_price_suffix();
    }

    /**
     * @param \WC_Product_Variable $product
     *
     * @return \WC_Product|null
     */
    private function _get_default_or_min_variation_in_stock( \WC_Product_Variable $product ): ?\WC_Product {
        $variation = null;

        $default_attributes = $product->get_default_attributes();
        if ( ! empty( $default_attributes ) ) {
            foreach ( $product->get_children() as $variation_id ) {
                $child = wc_get_product( $variation_id );
                if ( $child && $child->get_attributes() === $default_attributes && $child->is_in_stock() ) {
                    $variation = $child;
                    break;
                }
            }
        }

        if ( ! $variation ) {
            $min_price = null;
            foreach ( $product->get_children() as $variation_id ) {
                $child = wc_get_product( $variation_id );
                if ( $child && $child->is_in_stock() ) {
                    $price = (float) $child->get_price();
                    if ( $min_price === null || $price < $min_price ) {
                        $min_price = $price;
                        $variation = $child;
                    }
                }
            }
        }

        return $variation;
    }

    /**
     * @return bool|null
     */
    public function wc_ajax_update_mini_cart_qty(): ?bool {
        if ( ! wp_doing_ajax() ) {
            return false;
        }

        $cart_item_key = wc_clean( $_POST['cart_item_key'] ?? '' );
        $quantity      = max( 0, (int) ( $_POST['quantity'] ?? 0 ) );

        if ( ! $cart_item_key || ! WC()->cart->get_cart_item( $cart_item_key ) ) {
            wp_send_json_error( [ 'message' => 'Invalid cart item.' ] );
        }

        \WC()->cart->set_quantity( $cart_item_key, $quantity );
        \WC_AJAX::get_refreshed_fragments();
        die();
    }

    /**
     * @param $html
     * @param $rating
     * @param $count
     *
     * @return string
     */
    public function getRatingHtml( $html, $rating, $count ): string {
        $return = '';

        if ( 0 < $rating ) {
            $label = sprintf( __( 'Rated %s out of 5', 'woocommerce' ), $rating );

            $return .= '<div class="loop-stars-rating" role="img" aria-label="' . esc_attr( $label ) . '">';
            $return .= \wc_get_star_rating_html( $rating, $count );
            $return .= '</div>';
        }

        return $return;
    }

    /**
     * @return void
     */
    public function validate_otp_login(): void {
        if ( empty( $_POST['authcode'] ) ||
             empty( $_POST['uid'] ) ||
             empty( $_POST['_csrf_token'] ) ||
             ! wp_verify_nonce( wp_unslash( $_POST['_csrf_token'] ), 'wc_otp_validate_nonce' )
        ) {
            return;
        }

        $customer_id = (int) $_POST['uid'];
        $entered     = preg_replace( '/\D/', '', (string) wp_unslash( $_POST['authcode'] ) );

        // Transient data
        $hash     = get_transient( sprintf( self::KEY_OTP, $customer_id ) );
        $attempts = (int) get_transient( sprintf( self::KEY_ATTEMPT, $customer_id ) );

        try {
            $validation_error  = new \WP_Error();
            $validation_errors = $validation_error->get_error_messages();

            if ( 1 === count( $validation_errors ) ) {
                throw new \Exception( $validation_error->get_error_message() );
            }

            if ( $validation_errors ) {
                foreach ( $validation_errors as $message ) {
                    wc_add_notice( '<strong>' . __( 'Error:', 'woocommerce' ) . '</strong> ' . $message, 'error' );
                }
                throw new \Exception();
            }

            if ( false === $hash ) {
                $this->_load_otp_form( [
                        'action'   => esc_url( add_query_arg( 'action', self::ACTION_VALIDATE, wc_get_page_permalink( 'myaccount' ) ) ),
                        'template' => 'myaccount/page-otp-login.php',
                        'uid'      => $customer_id,
                        'send_at'  => (int) get_user_meta( $customer_id, self::META_LASTSEND, true ),
                        'error'    => __( 'Verification code expired – please request a new code.', TEXT_DOMAIN ),
                ] );
            }

            // Compare
            if ( ! hash_equals( $hash, wp_hash( $entered ) ) ) {
                // +1 failed attempt
                $attempts ++;
                set_transient( sprintf( self::KEY_ATTEMPT, $customer_id ), $attempts, self::OTP_LIFETIME );

                // Too many attempts?
                if ( $attempts >= self::MAX_ATTEMPTS ) {
                    $this->_wc_clear_otp_data( $customer_id );
                    throw new \Exception( __( 'Too many incorrect attempts. Please try again later.', TEXT_DOMAIN ) );
                }

                $this->_load_otp_form( [
                        'action'   => esc_url( add_query_arg( 'action', self::ACTION_VALIDATE, wc_get_page_permalink( 'myaccount' ) ) ),
                        'template' => 'myaccount/page-otp-login.php',
                        'uid'      => $customer_id,
                        'send_at'  => (int) get_user_meta( $customer_id, self::META_LASTSEND, true ),
                        'error'    => sprintf( __( 'Invalid code. You have %1$d of %2$d attempts left.', TEXT_DOMAIN ), self::MAX_ATTEMPTS - $attempts, self::MAX_ATTEMPTS ),
                ] );
            }

            // Success → log the user in and redirect
            wc_set_customer_auth_cookie( $customer_id );

            $redirect = ! empty( $_POST['redirect_to'] ) ? $_POST['redirect_to'] : wc_get_page_permalink( 'myaccount' );
            wp_safe_redirect( esc_url_raw( wp_unslash( $redirect ) ) );
            exit;

        } catch ( \Exception $e ) {
            if ( $e->getMessage() ) {
                wc_add_notice( '<strong>' . __( 'Error:', 'woocommerce' ) . '</strong> ' . $e->getMessage(), 'error' );
            }
        }
    }

    /**
     * @return void
     */
    public function process_otp_login(): void {
        if (
                empty( $_POST['otp_register'] ) ||
                empty( $_POST['email'] ) ||
                empty( $_POST['_csrf_token'] ) ||
                ! wp_verify_nonce( wp_unslash( $_POST['_csrf_token'] ), 'wc_otp_register_nonce' )
        ) {
            return;
        }

        $username = '';
        $password = '';
        $email    = wp_unslash( $_POST['email'] );

        try {
            $validation_error  = new \WP_Error();
            $validation_errors = $validation_error->get_error_messages();

            if ( 1 === count( $validation_errors ) ) {
                throw new \Exception( $validation_error->get_error_message() );
            }

            if ( $validation_errors ) {
                foreach ( $validation_errors as $message ) {
                    wc_add_notice( '<strong>' . __( 'Error:', 'woocommerce' ) . '</strong> ' . $message, 'error' );
                }
                throw new \Exception();
            }

            $new_customer = $this->_wc_create_new_customer( sanitize_email( $email ), wc_clean( $username ), $password );

            if ( is_wp_error( $new_customer ) ) {
                throw new \Exception( $new_customer->get_error_message() );
            }

            // Send Email (respects cool-down)
            $result = $this->_wc_maybe_send_otp_email( $new_customer, $email );
            if ( $result === false ) {
                $this->_wc_clear_otp_data( $new_customer );
                throw new \Exception( __( 'OTP could not be sent.', TEXT_DOMAIN ) );
            }

            // Show an OTP form
            $this->_load_otp_form( [
                    'action'   => esc_url( add_query_arg( 'action', self::ACTION_VALIDATE, wc_get_page_permalink( 'myaccount' ) ) ),
                    'template' => 'myaccount/page-otp-login.php',
                    'uid'      => $new_customer,
                    'send_at'  => (int) get_user_meta( $new_customer, self::META_LASTSEND, true ),
            ] );

        } catch ( \Exception $e ) {
            if ( $e->getMessage() ) {
                wc_add_notice( '<strong>' . __( 'Error:', 'woocommerce' ) . '</strong> ' . $e->getMessage(), 'error' );
            }
        }
    }

    /* ---------- INTERNAL ------------------------------------------------ */
  

    /**
     * @return void
     */
    public function wc_template_loop_product_link_open(): void {
        global $product;

        if ( ! ( $product instanceof \WC_Product ) ) {
            return;
        }

        $link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );

        echo '<a href="' . esc_url( $link ) . '" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" title="' . esc_attr( $product->get_title() ) . '">';
    }

    /**
     * @return void
     */
    // public function wc_template_loop_product_wishlist_button(): void {
    //     echo \HD_Helper::doShortcode( 'yith_wcwl_add_to_wishlist' );
    // }

    
}