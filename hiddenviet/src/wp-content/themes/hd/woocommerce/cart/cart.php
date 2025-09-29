<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<section class="checkout_page">
    <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
        <input type="hidden" name="update_cart" value="1" />
        <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
        <?php do_action( 'woocommerce_before_cart_table' ); ?>
        <div class="cart-title">
            YOUR CART
        </div>
        <div class="cart-list">
            <?php do_action( 'woocommerce_before_cart_contents' ); ?>

            <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
        $_product        = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
        $product_id      = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
        if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
            continue;
        }
        $product_name    = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
        $product_link    = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
        $thumbnail       = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

        $adult    = isset($cart_item['adult_quantity'])    ? (int)$cart_item['adult_quantity']    : 1;
        $children = isset($cart_item['children_quantity']) ? (int)$cart_item['children_quantity'] : 0;
        $baby     = isset($cart_item['baby_quantity'])     ? (int)$cart_item['baby_quantity']     : 0;
    	?>
            <div class="cart-card <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>"
                data-key="<?php echo esc_attr($cart_item_key); ?>">
                <!-- ROW 1: remove + thumbnail + title -->
                <div class="cart-row cart-row--head">
                    <div class="cc-thumb">
                        <div class="cc-remove">
                            <?php
                echo apply_filters(
                    'woocommerce_cart_item_remove_link',
                    sprintf(
                        '<a role="button" href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                        esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                        esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
                        esc_attr( $product_id ),
                        esc_attr( $_product->get_sku() )
                    ),
                    $cart_item_key
                );
                ?>
                        </div>
                        <?php
                if ( $product_link ) {
                    printf( '<a href="%s">%s</a>', esc_url( $product_link ), $thumbnail ); // phpcs:ignore
                } else {
                    echo $thumbnail; // phpcs:ignore
                }
                ?>
                    </div>

                    <div class="cc-title">
                        <?php
                if ( $product_link ) {
                    echo wp_kses_post( sprintf( '<a href="%s">%s</a>', esc_url( $product_link ), $_product->get_name() ) );
                } else {
                    echo wp_kses_post( $product_name . '&nbsp;' );
                }

                do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
                echo wc_get_formatted_cart_item_data( $cart_item ); // meta
                if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                    echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
                }
                ?>
                    </div>
                </div>

                <!-- ROW 2: PASSENGER -->
                <div class="cart-row cart-row--passenger">
                    <div class="passenger-head"><?php echo esc_html__('PASSENGER', 'yourtheme'); ?></div>

                    <div class="passenger-grid">
                        <div class="passenger-item">
                            <div class="item-type">
                                <div class="p-title">Adult</div>
                                <div class="p-sub"><?php _e('12 and up','yourtheme'); ?></div>
                            </div>
                            <div class="p-qty">
                                <button class="p-btn minus" type="button">−</button>
                                <input class="p-input" type="number" min="1" step="1"
                                    name="cart[<?php echo esc_attr($cart_item_key); ?>][adult_quantity]"
                                    value="<?php echo esc_attr($adult); ?>">
                                <button class="p-btn plus" type="button">+</button>
                            </div>
                        </div>

                        <div class="passenger-item">
                            <div class="item-type">
                                <div class="p-title">Children</div>
                                <div class="p-sub"><?php _e('2 - 11 years old','yourtheme'); ?></div>
                            </div>
                            <div class="p-qty">
                                <button class="p-btn minus" type="button">−</button>
                                <input class="p-input" type="number" min="0" step="1"
                                    name="cart[<?php echo esc_attr($cart_item_key); ?>][children_quantity]"
                                    value="<?php echo esc_attr($children); ?>">
                                <button class="p-btn plus" type="button">+</button>
                            </div>
                        </div>

                        <div class="passenger-item">
                            <div class="item-type">
                                <div class="p-title">Baby</div>
                                <div class="p-sub"><?php _e('Under 2 years old','yourtheme'); ?></div>
                            </div>
                            <div class="p-qty">
                                <button class="p-btn minus" type="button">−</button>
                                <input class="p-input" type="number" min="0" step="1"
                                    name="cart[<?php echo esc_attr($cart_item_key); ?>][baby_quantity]"
                                    value="<?php echo esc_attr($baby); ?>">
                                <button class="p-btn plus" type="button">+</button>
                            </div>
                        </div>
                        <div class="cart-actions">
                            <button type="submit" class="button" name="update_cart"
                                value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>">
                                <?php esc_html_e( 'Update cart', 'woocommerce' ); ?>
                            </button>

                            <?php do_action( 'woocommerce_cart_actions' ); ?>
                            <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php do_action( 'woocommerce_cart_contents' ); ?>

            <!-- ROW 3: back to shop -->
            <div class="cart-row cart-row--footer">
                <a class="cc-back" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
                    <span class="cc-back-icon">←</span>
                    <?php _e('Continue viewing products', 'yourtheme'); ?>
                </a>
            </div>
        </div>


        <?php do_action( 'woocommerce_after_cart_table' ); ?>
    </form>

    <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

    <div class="cart-collaterals">
        <?php
		/**
		 * Cart collaterals hook.
		 *
		 * @hooked woocommerce_cross_sell_display
		 * @hooked woocommerce_cart_totals - 10
		 */
		do_action( 'woocommerce_cart_collaterals' );
	?>
    </div>

    <?php do_action( 'woocommerce_after_cart' ); ?>
</section>