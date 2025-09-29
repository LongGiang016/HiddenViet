<?php
\defined('ABSPATH') || die;

/**
 * ================================================================
 * WooCommerce – Customizations (refactored, named callbacks)
 * ================================================================
 */


/* -----------------------------------------------------------------
 * REGISTER HOOKS
 * ----------------------------------------------------------------- */

/** Loop footer */
add_action('woocommerce_shop_loop_footer', 'hd_wc_product_taxonomy_archive_footer');

/** Buy now button + handler */
add_action('woocommerce_after_add_to_cart_button', 'hd_wc_add_buy_now_button');
add_action('template_redirect', 'hd_wc_handle_buy_now_redirect');

/** Wishlist (YITH) */
add_action('woocommerce_after_add_to_cart_button', 'hd_wc_add_wishlist_button', 99);

/** Single product: info header, detail & book, reviews block */
add_action('woocommerce_before_single_product_summary', 'hd_wc_single_product_info_header', 25);
add_action('woocommerce_before_single_product_summary', 'hd_wc_single_product_desc_and_book', 26);
add_action('woocommerce_before_single_product_summary', 'hd_wc_single_product_reviews_wrap', 27);

/** Single product: meta top (destination + rating) */
add_action('woocommerce_single_product_summary', 'hd_wc_single_product_meta_top', 6);

/** Loop: brand label + destination label + stars + price/readmore */
add_action('woocommerce_shop_loop_item_title', 'hd_wc_loop_brand_label', 9);
add_action('woocommerce_shop_loop_item_title', 'hd_wc_loop_destination_label', 12);
add_action('woocommerce_after_shop_loop_item_title', 'hd_wc_loop_stars_rating_label', 6);
add_action('woocommerce_after_shop_loop_item', 'hd_wc_loop_price_readmore_row', 7);

/** Loop: product badge */
add_action('woocommerce_before_shop_loop_item_title', 'hd_wc_loop_product_badge');

/** Single: sale extra notice */
add_action('woocommerce_before_single_product', 'hd_wc_product_sale_extra', 99);

/** Taxonomies: activity, time, destination */
add_action('init', 'hd_register_activities_taxonomy');
add_action('init', 'hd_register_time_taxonomy');
add_action('init', 'hd_register_destination_taxonomy');

/** Destination taxonomy admin: media + form fields + save + list columns */
add_action('admin_enqueue_scripts', 'hd_destination_admin_enqueue_media');
add_action('destination_add_form_fields', 'hd_destination_add_form_fields');
add_action('destination_edit_form_fields', 'hd_destination_edit_form_fields');
add_action('created_destination', 'hd_destination_save_thumbnail_meta');
add_action('edited_destination', 'hd_destination_save_thumbnail_meta');
add_action('admin_footer', 'hd_destination_admin_media_js');
add_filter('manage_edit-destination_columns', 'hd_destination_list_columns');
add_filter('manage_destination_custom_column', 'hd_destination_list_custom_column', 10, 3);

/** Cart: save custom quantities & dynamic prices & default passenger */
add_action('woocommerce_update_cart_action_cart_updated', 'hd_save_custom_cart_quantities');
add_action('woocommerce_before_calculate_totals', 'hd_cart_item_dynamic_price', 20, 1);
add_action('woocommerce_add_to_cart', 'hd_cart_set_default_passenger', 10, 6);

/** Cart page assets & inline handlers */
add_action('wp_enqueue_scripts', 'hd_passenger_enqueue_assets');
add_action('wp_footer', 'hd_passenger_inline_script', 100);

/** AJAX: update passenger on cart */
add_action('wp_ajax_hd_update_passenger', 'hd_update_passenger');
add_action('wp_ajax_nopriv_hd_update_passenger', 'hd_update_passenger');

/** Product data (admin): children/baby price fields + save */
add_action('woocommerce_product_options_pricing', 'hd_product_pricing_extra_fields');
add_action('woocommerce_admin_process_product_object', 'hd_product_pricing_extra_save');

/** Order line item meta (checkout) + show item data on checkout only */
add_filter('woocommerce_get_item_data', 'hd_checkout_only_show_passengers', 10, 2);
add_action('woocommerce_checkout_create_order_line_item', 'hd_checkout_add_passenger_meta_to_item', 10, 4);

/** Force English text on Cart/Checkout only */
add_filter('gettext', 'hd_force_english_on_cart_checkout', 20, 3);

/** Product query filter via query string dest/work */
add_action('woocommerce_product_query', 'hd_filter_products_by_query');


/* -----------------------------------------------------------------
 * CALLBACKS
 * ----------------------------------------------------------------- */

/** Loop footer template */
function hd_wc_product_taxonomy_archive_footer(): void {
	wc_get_template('loop/footer.php');
}

/** Buy now button */
function hd_wc_add_buy_now_button(): void {
	global $product;
	if ($product && ($product->is_type('simple') || $product->is_type('variable'))) { ?>
<button type="submit" name="buy_now" class="button buy-now-button">
    <?php echo __('Mua ngay', TEXT_DOMAIN); ?>
</button>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('form.cart');
    if (!form) return;
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'buy_now_product_id';
    input.value = '<?= esc_attr($product->get_id()) ?>';
    form.appendChild(input);
});
</script>
<?php }
}

/** Wishlist shortocode */
function hd_wc_add_wishlist_button(): void {
	echo \HD_Helper::doShortcode('yith_wcwl_add_to_wishlist');
}

/** Handle buy now redirect */
function hd_wc_handle_buy_now_redirect(): void {
	if (!isset($_POST['buy_now'])) return;

	if (isset($_POST['variation_id']) && empty($_POST['variation_id'])) {
		wp_safe_redirect(\HD_Helper::current());
		exit;
	}

	$product_id = !empty($_POST['variation_id'])
		? (int) $_POST['variation_id']
		: (int) $_POST['buy_now_product_id'];

	WC()->cart->empty_cart();
	WC()->cart->add_to_cart($product_id);
	wp_safe_redirect(wc_get_checkout_url());
	exit;
}

/** Single product: info header (max guests, min age, address, time badge) */
function hd_wc_single_product_info_header(): void {
	global $product;
	if (!($product instanceof WC_Product)) return;

	$product_max_guests = \HD_Helper::getField('maximum_guests', $product->get_id()) ?: '40';
	$product_badge      = \HD_Helper::getField('product_badge', $product->get_id()) ?: '2 day';
	$product_min_age    = \HD_Helper::getField('minimum_age', $product->get_id()) ?: '3';
	$terms              = get_the_terms($product->get_id(), 'destination');
	$product_address    = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';

	?>
<div class="product-infor">
    <div class="container">
        <div class="infor-list">
            <div class="pro-item">
                <i class="fa-light fa-calendar-days"></i>
                <div class="pro-content">
                    <span class="label">Time</span>
                    <?php
						if (is_array($product_badge)) {
							foreach ($product_badge as $badge) {
								echo '<span class="value">' . get_the_title($badge) . '</span>';
							}
						} else {
							echo '<span class="value">' . esc_html($product_badge) . '</span>';
						}
						?>
                </div>
            </div>
            <div class="pro-item">
                <i class="fa-light fa-users"></i>
                <div class="pro-content">
                    <span class="label">Maximum guests</span>
                    <span class="value"><?= esc_html($product_max_guests) ?> people</span>
                </div>
            </div>
            <div class="pro-item">
                <i class="fa-light fa-user"></i>
                <div class="pro-content">
                    <span class="label">Minimum age</span>
                    <span class="value"><?= esc_html($product_min_age) ?> years old</span>
                </div>
            </div>
            <div class="pro-item">
                <i class="fa-light fa-location-dot"></i>
                <div class="pro-content">
                    <span class="label">Address</span>
                    <span class="value"><?= esc_html($product_address) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}

/** Single product: description + book/advise card */
function hd_wc_single_product_desc_and_book(): void {
	if (!is_product()) return;
	global $product;
	if (!($product instanceof WC_Product)) return;

	$desc                    = $product->get_description();
	$price_html              = $product->get_price_html();
	$product_badge           = \HD_Helper::getField('product_badge', $product->get_id()) ?: '2 day';
	$product_departure_date  = \HD_Helper::getField('departure_date', $product->get_id()) ?: '';
	$terms                   = get_the_terms($product->get_id(), 'destination');
	$product_address         = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';

	echo '<section class="product-detail-wrap"><div class="container"><div class="product-detail-grid row">';

	// Left
	echo '<div class="product-detail-left">';
	if ($desc) {
		echo '<div class="product-description__content">' . apply_filters('the_content', $desc) . '</div>';
	}
	echo '</div>';

	// Right
	echo '<aside class="product-detail-right"><div class="book-card">';

	echo '<div class="book-price-detail">';
	echo '  <div class="book-price-title"><i class="fa-light fa-tag"></i><span>Price:</span></div>';
	echo '  <div class="book-price">' . $price_html . '</div>';
	echo '</div>';

	echo '<div class="tab-group">';
	echo '  <div class="tab-buttons">';
	echo '    <button class="book-tab active" data-pane="book">Book tour</button>';
	echo '    <button class="book-tab" data-pane="advise">Advise</button>';
	echo '  </div>';
	echo '  <div class="tab-content">';

	echo '    <div class="book-pane" data-pane="book">';
	echo '      <div class="book-depart book-content"><i class="fa-light fa-location-dot"></i><span>Depart:</span><span>' . esc_html($product_address) . '</span></div>';
	echo '      <div class="book-depart-date book-content"><i class="fa-light fa-calendar-days"></i><span>Depart:</span><span>' . esc_html($product_departure_date) . '</span></div>';
	echo '      <div class="book-time book-content"><i class="fa-light fa-clock"></i><span>Time:</span>';
	if (is_array($product_badge)) {
		foreach ($product_badge as $badge) echo '<span>' . get_the_title($badge) . '</span>';
	} else {
		echo '<span>' . esc_html($product_badge) . '</span>';
	}
	echo '      </div>';

	echo '      <form class="cart" method="post" action="' . esc_url(wc_get_cart_url()) . '">';
	echo '        <input type="hidden" name="add-to-cart" value="' . esc_attr($product->get_id()) . '">';
	echo '        <input type="hidden" name="quantity" value="1">';
	echo '        <input type="hidden" name="book_now" value="1">';
	echo '        <button type="submit" class="button book-now-btn">Book Now</button>';
	echo '      </form>';

	echo '    </div>'; // book pane

	echo '    <div class="book-pane is-hidden" data-pane="advise"></div>';

	echo '  </div>'; // tab-content
	echo '</div>'; // tab-group

	echo '</div></aside>'; // book-card + aside

	echo '</div></div></section>';
}

/** Single product: reviews wrap (let comments_template render) */
function hd_wc_single_product_reviews_wrap(): void {
	if (!is_product()) return;
	if ('yes' !== get_option('woocommerce_enable_reviews')) return;

	echo '<section class="product-reviews-wrap"><div class="container">';
	comments_template();
	echo '</div></section>';
}

/** Single product: top meta (destination + rating) */
function hd_wc_single_product_meta_top(): void {
	global $product;
	if (!($product instanceof WC_Product)) return;

	$terms = get_the_terms($product->get_id(), 'destination');
	$name  = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
	$avg   = (float) $product->get_average_rating();
	$count = (int) $product->get_review_count();
	$full  = (int) floor($avg);
	$half  = ($avg - $full) >= 0.5 ? 1 : 0;
	$empty = 5 - $full - $half;

	echo '<div class="product-meta-top">';
	echo '<div class="product-destination-label"><i class="fa-light fa-location-dot" aria-hidden="true"></i>';
	if ($name) echo '<span class="product-destination-title">' . esc_html($name) . '</span>';
	echo '</div>';

	echo '<div class="stars-rating-label" aria-label="' . esc_attr($avg ? "Rated $avg out of 5 ($count)" : "No ratings yet") . '">';
	for ($i=0;$i<$full;$i++)  echo '<i class="fa-solid fa-star"></i>';
	if ($half)                echo '<i class="fa-solid fa-star-half-stroke"></i>';
	for ($i=0;$i<$empty;$i++) echo '<i class="fa-regular fa-star"></i>';
	echo '</div>';

	echo '</div>';
}

/** Loop: brand label */
function hd_wc_loop_brand_label(): void {
	global $product;
	if (!$product) return;
	$brands = wp_get_post_terms($product->get_id(), 'product_brand');
	if (!empty($brands) && !is_wp_error($brands)) {
		echo '<span class="product-brand-label">' . esc_html($brands[0]->name) . '</span>';
	}
}

/** Loop: destination label */
function hd_wc_loop_destination_label(): void {
	global $product;
	if (!($product instanceof WC_Product)) return;

	$terms = get_the_terms($product->get_id(), 'destination');
	if ($terms && !is_wp_error($terms)) {
		$dest = reset($terms);
		echo '<div class="product-destination-label"><i class="fa-light fa-location-dot"></i><span class="product-destination-title">'
			. esc_html($dest->name) . '</span></div>';
	} else {
		echo '<div class="product-destination-label"><i class="fa-light fa-location-dot"></i></div>';
	}
}

/** Loop: stars rating */
function hd_wc_loop_stars_rating_label(): void {
	global $product;
	if (!($product instanceof WC_Product)) return;

	$avg   = (float) $product->get_average_rating();
	$full  = (int) floor($avg);
	$half  = ($avg - $full) >= 0.5 ? 1 : 0;
	$empty = 5 - $full - $half;

	echo '<div class="stars-rating-label" aria-label="' . esc_attr($avg ? "Rated $avg out of 5" : "No ratings yet") . '">';
	for ($i=0;$i<$full;$i++)  echo '<i class="fa-solid fa-star"></i>';
	if ($half)                echo '<i class="fa-solid fa-star-half-stroke"></i>';
	for ($i=0;$i<$empty;$i++) echo '<i class="fa-regular fa-star"></i>';
	echo '</div>';
}

/** Loop: price + Discover button row */
function hd_wc_loop_price_readmore_row(): void {
	global $product;
	if (!($product instanceof WC_Product)) return;

	echo '<div class="wc-price-cart-row">';
	woocommerce_template_loop_price();
	echo '<a class="btn button wc-readmore" href="' . esc_url(get_permalink($product->get_id())) . '">'
		. esc_html__('Discover', 'woocommerce') . '</a>';
	echo '</div>';
}

/** Loop: product badge (time) */
function hd_wc_loop_product_badge(): void {
	global $product;
	if (!$product) return;

	$product_badge = \HD_Helper::getField('product_badge', $product->get_id());
	if ($product_badge) {
		echo '<div class="product-badge"><i class="fa-regular fa-clock"></i>';
		foreach ((array)$product_badge as $badge) {
			echo '<span>' . get_the_title($badge) . '</span>';
		}
		echo '</div>';
	}
}

/** Single: sale extra strip */
function hd_wc_product_sale_extra(): void {
	global $product;
	if (!$product) return;

	$product_sale_extra    = \HD_Helper::getField('product_sale_extra', $product->get_id());
	$product_extra_bgcolor = $product_sale_extra['product_extra_bgcolor'] ?? '';
	$product_extra_color   = $product_sale_extra['product_extra_color'] ?? '';
	$product_extra_content = $product_sale_extra['product_extra_content'] ?? '';

	if (!\HD_Helper::stripSpace($product_extra_content)) return;

	$css = '';
	if (!empty($product_extra_bgcolor)) $css .= 'background-color:' . $product_extra_bgcolor . ';';
	if (!empty($product_extra_color))   $css .= 'color:' . $product_extra_color . ';';
	echo !empty($product_extra_bgcolor) ? '<style>.product-sale-extra>.container>.entry{' . $css . '}</style>' : '';
	?>
<div class="product-sale-extra">
    <div class="container">
        <div class="entry"><?= $product_extra_content ?></div>
    </div>
</div>
<?php
}

/** Activities taxonomy */
function hd_register_activities_taxonomy(): void {
	$labels = [
		'name'                       => __('Activities', 'yourtext'),
		'singular_name'              => __('Activity', 'yourtext'),
		'search_items'               => __('Search Activities', 'yourtext'),
		'all_items'                  => __('All Activities', 'yourtext'),
		'edit_item'                  => __('Edit Activity', 'yourtext'),
		'view_item'                  => __('View Activity', 'yourtext'),
		'update_item'                => __('Update Activity', 'yourtext'),
		'add_new_item'               => __('Add New Activity', 'yourtext'),
		'new_item_name'              => __('New Activity Name', 'yourtext'),
		'separate_items_with_commas' => __('Separate activities with commas', 'yourtext'),
		'add_or_remove_items'        => __('Add or remove activities', 'yourtext'),
		'choose_from_most_used'      => __('Choose from the most used', 'yourtext'),
		'not_found'                  => __('No activities found', 'yourtext'),
		'menu_name'                  => __('Activities', 'yourtext'),
	];
	$args = [
		'labels'            => $labels,
		'public'            => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_admin_column' => true,
		'show_in_quick_edit'=> true,
		'show_in_nav_menus' => true,
		'show_tagcloud'     => true,
		'show_in_rest'      => true,
		'query_var'         => 'activity',
		'rewrite'           => ['slug' => 'activity'],
		'hierarchical'      => false,
		'capabilities'      => [
			'manage_terms' => 'manage_product_terms',
			'edit_terms'   => 'edit_product_terms',
			'delete_terms' => 'delete_product_terms',
			'assign_terms' => 'assign_product_terms',
		],
	];
	register_taxonomy('activity', ['product'], $args);
}

/** Time taxonomy */
function hd_register_time_taxonomy(): void {
	$labels = [
		'name'              => __('Times', 'yourtext'),
		'singular_name'     => __('Time', 'yourtext'),
		'search_items'      => __('Search Times', 'yourtext'),
		'all_items'         => __('All Times', 'yourtext'),
		'parent_item'       => __('Parent Time', 'yourtext'),
		'parent_item_colon' => __('Parent Time:', 'yourtext'),
		'edit_item'         => __('Edit Time', 'yourtext'),
		'update_item'       => __('Update Time', 'yourtext'),
		'add_new_item'      => __('Add New Time', 'yourtext'),
		'new_item_name'     => __('New Time Name', 'yourtext'),
		'menu_name'         => __('Times', 'yourtext'),
	];
	$args = [
		'labels'            => $labels,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'hierarchical'      => true,
		'rewrite'           => ['slug' => 'time','with_front'=>false],
		'capabilities'      => [
			'manage_terms' => 'manage_product_terms',
			'edit_terms'   => 'edit_product_terms',
			'delete_terms' => 'delete_product_terms',
			'assign_terms' => 'assign_product_terms',
		],
	];
	register_taxonomy('time', ['product'], $args);
}

/** Destination taxonomy */
function hd_register_destination_taxonomy(): void {
	$labels = [
		'name'              => __('Destinations', 'yourtext'),
		'singular_name'     => __('Destination', 'yourtext'),
		'search_items'      => __('Search Destinations', 'yourtext'),
		'all_items'         => __('All Destinations', 'yourtext'),
		'parent_item'       => __('Parent Destination', 'yourtext'),
		'parent_item_colon' => __('Parent Destination:', 'yourtext'),
		'edit_item'         => __('Edit Destination', 'yourtext'),
		'update_item'       => __('Update Destination', 'yourtext'),
		'add_new_item'      => __('Add New Destination', 'yourtext'),
		'new_item_name'     => __('New Destination Name', 'yourtext'),
		'menu_name'         => __('Destinations', 'yourtext'),
	];
	$args = [
		'labels'            => $labels,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'hierarchical'      => true,
		'rewrite'           => ['slug'=>'destination','with_front'=>false],
		'capabilities'      => [
			'manage_terms' => 'manage_product_terms',
			'edit_terms'   => 'edit_product_terms',
			'delete_terms' => 'delete_product_terms',
			'assign_terms' => 'assign_product_terms',
		],
	];
	register_taxonomy('destination', ['product'], $args);
}

/** Destination admin helpers */
function hd_destination_admin_enqueue_media(): void {
	if (isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'destination') {
		wp_enqueue_media();
	}
}
function hd_destination_add_form_fields(): void { ?>
<div class="form-field term-thumbnail-wrap">
    <label><?php _e('Thumbnail','yourtext'); ?></label>
    <div style="display:flex;align-items:center;gap:10px;">
        <img id="dest-thumb-preview" src=""
            style="width:60px;height:60px;object-fit:cover;border:1px solid #ddd;border-radius:6px;display:none;">
        <input type="hidden" name="destination_thumbnail_id" id="dest_thumb_id" value="">
        <button type="button" class="button" id="dest-thumb-upload"><?php _e('Upload/Add image','yourtext'); ?></button>
        <button type="button" class="button" id="dest-thumb-remove"
            style="display:none;"><?php _e('Remove','yourtext'); ?></button>
    </div>
</div>
<?php }
function hd_destination_edit_form_fields($term): void {
	$thumb_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
	$src = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'thumbnail') : ''; ?>
<tr class="form-field term-thumbnail-wrap">
    <th scope="row"><label><?php _e('Thumbnail','yourtext'); ?></label></th>
    <td>
        <div style="display:flex;align-items:center;gap:10px;">
            <img id="dest-thumb-preview" src="<?php echo esc_url($src); ?>"
                style="width:60px;height:60px;object-fit:cover;border:1px solid #ddd;border-radius:6px;<?php echo $src?'':'display:none;'; ?>">
            <input type="hidden" name="destination_thumbnail_id" id="dest_thumb_id"
                value="<?php echo esc_attr($thumb_id); ?>">
            <button type="button" class="button"
                id="dest-thumb-upload"><?php _e('Upload/Add image','yourtext'); ?></button>
            <button type="button" class="button" id="dest-thumb-remove" <?php echo $src?'':'style="display:none;"'; ?>>
                <?php _e('Remove','yourtext'); ?>
            </button>
        </div>
    </td>
</tr>
<?php }
function hd_destination_save_thumbnail_meta($term_id): void {
	if (isset($_POST['destination_thumbnail_id'])) {
		update_term_meta($term_id, 'thumbnail_id', (int) $_POST['destination_thumbnail_id']);
	}
}
function hd_destination_admin_media_js(): void {
	if (!isset($_GET['taxonomy']) || $_GET['taxonomy'] !== 'destination') return; ?>
<script>
(function($) {
    let frame;

    function setPreview(id, url) {
        $('#dest_thumb_id').val(id);
        $('#dest-thumb-preview').attr('src', url).show();
        $('#dest-thumb-remove').show();
    }
    $('#dest-thumb-upload').on('click', function(e) {
        e.preventDefault();
        if (frame) {
            frame.open();
            return;
        }
        frame = wp.media({
            title: '<?php echo esc_js(__('Select or upload image','yourtext')); ?>',
            button: {
                text: '<?php echo esc_js(__('Use this image','yourtext')); ?>'
            },
            multiple: false
        });
        frame.on('select', function() {
            const at = frame.state().get('selection').first().toJSON();
            setPreview(at.id, (at.sizes && at.sizes.thumbnail ? at.sizes.thumbnail.url : at.url));
        });
        frame.open();
    });
    $('#dest-thumb-remove').on('click', function(e) {
        e.preventDefault();
        $('#dest_thumb_id').val('');
        $('#dest-thumb-preview').attr('src', '').hide();
        $(this).hide();
    });
})(jQuery);
</script>
<?php }
function hd_destination_list_columns($cols){
	$new = ['cb'=>$cols['cb'], 'thumb'=>__('Thumb','yourtext')];
	unset($cols['cb']);
	return array_merge($new, $cols);
}
function hd_destination_list_custom_column($out, $col, $term_id){
	if ($col==='thumb'){
		$id  = (int) get_term_meta($term_id,'thumbnail_id',true);
		$src = $id ? wp_get_attachment_image_url($id,'thumbnail') : '';
		$out = $src ? '<img src="'.esc_url($src).'" style="width:40px;height:40px;object-fit:cover;border-radius:4px;" />' : '—';
	}
	return $out;
}

/** Save custom cart quantities from POST (non-AJAX update button) */
function hd_save_custom_cart_quantities($cart_updated) {
	if (isset($_POST['cart']) && is_array($_POST['cart'])) {
		foreach ($_POST['cart'] as $cart_item_key => $values) {
			$cart_item = WC()->cart->get_cart_item($cart_item_key);
			if ($cart_item) {
				WC()->cart->cart_contents[$cart_item_key]['adult_quantity']    = isset($values['adult_quantity']) ? absint($values['adult_quantity']) : 0;
				WC()->cart->cart_contents[$cart_item_key]['children_quantity'] = isset($values['children_quantity']) ? absint($values['children_quantity']) : 0;
				WC()->cart->cart_contents[$cart_item_key]['baby_quantity']     = isset($values['baby_quantity']) ? absint($values['baby_quantity']) : 0;
			}
		}
		WC()->cart->calculate_totals();
	}
	return $cart_updated;
}

/** Dynamic price per-line based on passenger quantities (keep WC qty=1) */
function hd_cart_item_dynamic_price($cart) {
	if (is_admin() && !defined('DOING_AJAX')) return;

	foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
		$product = $cart_item['data'];
		$base_price = $product->get_sale_price() !== ''
			? (float) $product->get_sale_price()
			: (float) $product->get_regular_price();
		$children_price = (float) $product->get_meta('_children_price');
		$baby_price     = (float) $product->get_meta('_baby_price');

		$adult_quantity    = isset($cart_item['adult_quantity']) ? (int)$cart_item['adult_quantity'] : 0;
		$children_quantity = isset($cart_item['children_quantity']) ? (int)$cart_item['children_quantity'] : 0;
		$baby_quantity     = isset($cart_item['baby_quantity']) ? (int)$cart_item['baby_quantity'] : 0;

		$total_price = ($adult_quantity * $base_price) + ($children_quantity * $children_price) + ($baby_quantity * $baby_price);
		$cart_item['data']->set_price($total_price);
	}
}

/** Default passenger when add_to_cart (and clamp WC quantity=1) */
function hd_cart_set_default_passenger($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data){
	if (isset(WC()->cart->cart_contents[$cart_item_key])) {
		WC()->cart->cart_contents[$cart_item_key]['adult_quantity']    = 1;
		WC()->cart->cart_contents[$cart_item_key]['children_quantity'] = 0;
		WC()->cart->cart_contents[$cart_item_key]['baby_quantity']     = 0;
		WC()->cart->cart_contents[$cart_item_key]['quantity']          = 1;
	}
	WC()->cart->set_session();
	WC()->cart->calculate_totals();
}

/** Enqueue passenger JS on cart page */
function hd_passenger_enqueue_assets(): void {
	if (function_exists('is_cart') && is_cart()) {
		wp_enqueue_script(
			'hd-passenger',
			get_stylesheet_directory_uri() . '/assets/js/hd-passenger.js',
			[], '1.0.0', true
		);
		wp_localize_script('hd-passenger', 'HD_PASSENGER', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce'    => wp_create_nonce('hd_passenger_nonce'),
		]);
	}
}

/** Inline script to handle +/- and AJAX update */
function hd_passenger_inline_script(): void {
	if (!function_exists('is_cart') || !is_cart()) return; ?>
<script>
(function() {
    function toInt(v) {
        v = parseInt(v || 0, 10);
        return isNaN(v) ? 0 : v;
    }

    function getKey(card) {
        if (!card) return null;
        if (card.dataset && card.dataset.key) return card.dataset.key;
        var any = card.querySelector('input[name^="cart["]');
        if (!any) return null;
        var m = any.name.match(/^cart\[(.+?)\]/);
        return m ? m[1] : null;
    }

    function sendUpdate(card) {
        if (!card) return;
        var key = getKey(card);
        if (!key) {
            console.warn('No cart key');
            return;
        }
        var adult = toInt((card.querySelector('input[name*="[adult_quantity]"]') || {}).value) || 1;
        var children = toInt((card.querySelector('input[name*="[children_quantity]"]') || {}).value) || 0;
        var baby = toInt((card.querySelector('input[name*="[baby_quantity]"]') || {}).value) || 0;

        var fd = new FormData();
        fd.append('action', 'hd_update_passenger');
        fd.append('nonce', '<?php echo wp_create_nonce('hd_passenger_nonce'); ?>');
        fd.append('key', key);
        fd.append('adult', Math.max(1, adult));
        fd.append('children', Math.max(0, children));
        fd.append('baby', Math.max(0, baby));

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(function(res) {
                if (res && res.success) {
                    var coll = document.querySelector('.cart-collaterals');
                    if (coll) coll.innerHTML = res.data.totals_html;
                    var lt = card.querySelector('[data-role="line-total"]');
                    if (lt && res.data.item_price_html) lt.innerHTML = res.data.item_price_html;
                } else {
                    console.error('AJAX error', res);
                }
            })
            .catch(function(err) {
                console.error('AJAX failed', err);
            });
    }

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.p-qty .p-btn');
        if (!btn) return;
        e.preventDefault();
        var wrap = btn.closest('.p-qty');
        var input = wrap && wrap.querySelector('.p-input');
        if (!input) return;
        var min = toInt(input.getAttribute('min')) || 0;
        var step = toInt(input.getAttribute('step')) || 1;
        var val = toInt(input.value);
        if (btn.classList.contains('minus')) val = Math.max(min, val - step);
        if (btn.classList.contains('plus')) val = val + step;
        input.value = val;
        var card = btn.closest('.cart-card');
        sendUpdate(card);
    });

    document.addEventListener('change', function(e) {
        var input = e.target.closest('.p-qty .p-input');
        if (!input) return;
        var min = toInt(input.getAttribute('min')) || 0;
        var val = Math.max(min, toInt(input.value));
        input.value = val;
        var card = input.closest('.cart-card');
        sendUpdate(card);
    });
})();
</script>
<?php }

/** AJAX handler: update passenger */
function hd_update_passenger(){
	check_ajax_referer('hd_passenger_nonce','nonce');

	$key      = isset($_POST['key']) ? wc_clean(wp_unslash($_POST['key'])) : '';
	$adult    = max(1, absint($_POST['adult'] ?? 1));
	$children = max(0, absint($_POST['children'] ?? 0));
	$baby     = max(0, absint($_POST['baby'] ?? 0));

	$cart = WC()->cart;
	$item = $cart ? $cart->get_cart_item($key) : null;
	if (!$item) {
		wp_send_json_error(['message' => 'Cart item not found']);
	}

	$cart->cart_contents[$key]['adult_quantity']    = $adult;
	$cart->cart_contents[$key]['children_quantity'] = $children;
	$cart->cart_contents[$key]['baby_quantity']     = $baby;
	$cart->cart_contents[$key]['quantity']          = 1;

	$cart->set_session();
	$cart->calculate_totals();

	ob_start(); woocommerce_cart_totals(); $totals_html = ob_get_clean();

	$product = $cart->cart_contents[$key]['data'];
	$item_price_html = wc_price(wc_get_price_to_display($product));

	wp_send_json_success([
		'totals_html'     => $totals_html,
		'item_price_html' => $item_price_html,
	]);
}

/** Product pricing extra fields (children/baby) */
function hd_product_pricing_extra_fields(): void {
	woocommerce_wp_text_input([
		'id'        => '_children_price',
		'class'     => 'wc_input_price short',
		'label'     => __('Children Price (₫)', 'yourtext'),
		'data_type' => 'price',
	]);
	woocommerce_wp_text_input([
		'id'        => '_baby_price',
		'class'     => 'wc_input_price short',
		'label'     => __('Baby Price (₫)', 'yourtext'),
		'data_type' => 'price',
	]);
}
function hd_product_pricing_extra_save($product): void {
	if (isset($_POST['_children_price'])) $product->update_meta_data('_children_price', wc_clean($_POST['_children_price']));
	if (isset($_POST['_baby_price']))     $product->update_meta_data('_baby_price', wc_clean($_POST['_baby_price']));
}

/** Show passenger lines on checkout only */
function hd_checkout_only_show_passengers($item_data, $cart_item){
	if (!is_checkout() || is_cart()) return $item_data;

	if (!empty($cart_item['adult_quantity']))    $item_data[] = ['key'=>'Adult',    'value'=>(int)$cart_item['adult_quantity']];
	if (!empty($cart_item['children_quantity'])) $item_data[] = ['key'=>'Children', 'value'=>(int)$cart_item['children_quantity']];
	if (!empty($cart_item['baby_quantity']))     $item_data[] = ['key'=>'Baby',     'value'=>(int)$cart_item['baby_quantity']];
	return $item_data;
}
function hd_checkout_add_passenger_meta_to_item($item, $cart_item_key, $values, $order){
	$adult    = isset($values['adult_quantity'])    ? (int) $values['adult_quantity']    : 0;
	$children = isset($values['children_quantity']) ? (int) $values['children_quantity'] : 0;
	$baby     = isset($values['baby_quantity'])     ? (int) $values['baby_quantity']     : 0;

	if ($adult)    $item->add_meta_data('Adult',    $adult,    true);
	if ($children) $item->add_meta_data('Children', $children, true);
	if ($baby)     $item->add_meta_data('Baby',     $baby,     true);
}

/** Force English on Cart/Checkout (selected strings) */
function hd_force_english_on_cart_checkout($translated, $text, $domain) {
	if (('woocommerce' !== $domain) || !(is_cart() || is_checkout())) return $translated;

	$map = [
		'Cart totals'         => 'Cart totals',
		'Subtotal'            => 'Subtotal',
		'Total'               => 'Total',
		'Proceed to checkout' => 'Proceed to checkout',
		'Coupon:'             => 'Coupon:',
		'Coupon code'         => 'Coupon code',
		'Apply coupon'        => 'Apply coupon',
		'Update cart'         => 'Update cart',
	];
	if (isset($map[$text])) return $map[$text];
	if (strpos($translated, 'Rank Discount') !== false) {
		return $translated; // hoặc đổi nếu muốn
	}
	return $translated;
}

/** Filter product archive by ?dest=&work= */
function hd_filter_products_by_query($q){
	if (is_admin()) return;

	$dest = isset($_GET['dest']) ? absint($_GET['dest']) : 0;
	$work = isset($_GET['work']) ? absint($_GET['work']) : 0;
	if (!$dest && !$work) return;

	$tax_query = (array) $q->get('tax_query');
	$tax_query['relation'] = 'AND';

	if ($dest) {
		$tax_query[] = ['taxonomy'=>'destination','field'=>'term_id','terms'=>[$dest]];
	}
	if ($work) {
		$tax_query[] = ['taxonomy'=>'activity','field'=>'term_id','terms'=>[$work]];
	}
	$q->set('tax_query', $tax_query);
}