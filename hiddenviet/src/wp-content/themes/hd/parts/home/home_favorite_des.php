<?php
\defined('ABSPATH') || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ($acf_fc_layout !== 'home_favorite_des') return;
if (!\HD_Helper::isWoocommerceActive()) return;

$full_man_hinh    = !empty($args['full_man_hinh']);
$home_title       = $args['home_title'] ?? '';
$home_desc        = $args['home_desc'] ?? '';
$home_product_cat = $args['re_product_cat'] ?? [];
$home_view_more   = $args['home_view_more'] ?? [];
$home_product_qty = (int)($args['home_product_qty'] ?? 4);

// optional
$navigation = !empty($args['home_navigation']);
$pagination = !empty($args['home_pagination']);

if (empty($home_product_cat)) return;

$cat_args = [
  'taxonomy'   => 'product_cat',
  'hide_empty' => false,
  'orderby'    => 'include',
  'include'    => wp_parse_id_list($home_product_cat),
];
$product_cats = get_terms($cat_args);
if (is_wp_error($product_cats) || empty($product_cats)) return;

$id         = substr(md5($acf_fc_layout.'-'.($args['id'] ?? 0)), 0, 10);
$full_class = $full_man_hinh ? ' full' : '';

$post_query = \HD_Helper::queryByTerms( $home_product_cat, 'product', 'product_cat', $home_product_qty );

?>
<section id="section-<?= esc_attr($id) ?>"
    class="section section-favorite-des section-products section-slide-products section-slides section-slide-shadow reveal-group"
    data-stagger="150">
    <div class="container<?= esc_attr($full_class) ?>">
        <div class="tour-tabs">
            <div class="tab-group">
                <div class="tab-left">
                    <div class="tour-title main-title card reveal">
                        <?= esc_html($home_title) ?>
                    </div>
                    <div class="tour-desc main-desc card reveal">
                        <?= esc_html($home_desc) ?>
                    </div>
                    <!-- Buttons -->
                    <div class="tab-buttons">
                        <?php $first = true; foreach ($product_cats as $cat): ?>
                        <button class="tab-btn btn <?= $first ? 'active' : '' ?>"
                            data-target="<?= esc_attr($id) ?>-tab-<?= esc_attr($cat->term_id) ?>">
                            <?= esc_html($cat->name) ?>
                        </button>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
                <div class="tab-right">
                    <?php echo \HD_Helper::ACFLink( $home_view_more, 'btn btn-link' ); ?>
                </div>

            </div>

            <!-- Contents -->
            <div class="tab-contents">
                <?php $first = true; foreach ($product_cats as $cat): ?>
                <div class="tab-content <?= $first ? 'active' : '' ?>"
                    id="<?= esc_attr($id) ?>-tab-<?= esc_attr($cat->term_id) ?>">
                    <?php
                        $n = new WP_Query([
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => $home_product_qty,
                        'tax_query'      => [[
                            'taxonomy' => 'product_cat',
                            'field'    => 'term_id',
                            'terms'    => (int) $cat->term_id,
                        ]],
                        ]);

                        if ($n->have_posts()):
                        $_data = [
                            'loop'       => true,
                            'autoview'   => true,
                            'smallgap'   => 15,
                            
                        ];
                        if ($navigation) $_data['navigation'] = true;
                        if ($pagination) $_data['pagination'] = 'bullets';

                        $swiper_data = json_encode($_data, JSON_UNESCAPED_UNICODE);
                        ?>
                    <div class="products products-list">
                        <div class="swiper-container">
                            <div class="w-swiper swiper">
                                <div class="swiper-wrapper" data-options='<?= $swiper_data ?>'>
                                    <?php $i = 0; while ($n->have_posts() && $i < $home_product_qty): $n->the_post(); ?>
                                    <div class="swiper-slide">
                                        <?php
                                            do_action('woocommerce_shop_loop');
                                            wc_get_template_part('content', 'product');
                                        ?>
                                    </div>
                                    <?php $i++; endwhile; wp_reset_postdata(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <!-- <?php $first = false; endforeach; ?> -->
            </div>
        </div>
    </div>
</section>