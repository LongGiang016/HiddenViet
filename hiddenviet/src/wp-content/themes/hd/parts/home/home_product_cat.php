<?php
\defined('ABSPATH') || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ($acf_fc_layout !== 'home_product_cat') return;
if (!\HD_Helper::isWoocommerceActive())   return;

$full_man_hinh    = $args['full_man_hinh'] ?? false;
$home_title       = $args['home_title'] ?? '';
$home_desc        = $args['home_desc'] ?? '';
$home_product_cat = $args['re_product_cat'] ?? [];

if (empty($home_product_cat)) return;

$cat_args = [
    'taxonomy'   => 'destination',
    'hide_empty' => false,
    'orderby'    => 'include', 
    'include'    => $home_product_cat,
];
$product_cats = get_terms($cat_args);
if (is_wp_error($product_cats) || empty($product_cats)) return;

$id         = $args['id'] ?? 0;
$id         = substr(md5($acf_fc_layout.'-'.$id), 0, 10);
$full_class = $full_man_hinh ? ' full' : '';
?>

<section id="section-<?= esc_attr($id) ?>" class="section section-product-cat reveal-group" data-stagger="120">
    <div class="container">
        <div class="cat-header">
            <div class="cat-title card reveal">
                <?= esc_html($home_title) ?>
            </div>
            <?php if ($home_desc): ?>
            <div class="cat-desc card reveal">
                <?= esc_html($home_desc) ?>
            </div>
            <?php endif; ?>

        </div>
        <div class="cat-grid ">
            <?php foreach ($product_cats as $cat): 
                $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
                $link     = get_term_link($cat);
                if (is_wp_error($link)) { continue; } ?>

            <div class="cat-item card reveal">
                <a href="<?= esc_url($link) ?>" class="cat-card">
                    <?php if ($thumb_id): ?>
                    <span class="thumb"><?= \HD_Helper::attachmentImageHTML( $thumb_id, 'medium' ) ?></span>
                    <?php endif; ?>
                    <span class="title"><?= esc_html($cat->name) ?></span>
                </a>
            </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>