<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'home_customer_reviews' ) {
	return;
}

if ( ! \HD_Helper::isWoocommerceActive() ) {
    return;
}

$home_title = $args['home_title'] ?? '';
$home_sub_title = $args['home_sub_title'] ?? '';
$home_desc  = $args['home_desc'] ?? '';
$home_cus_reviews_list = $args['home_cus_reviews_list'] ?? [];

$pagination         = $args['pagination'] ?? false;
$navigation         = $args['home_navigation'] ?? false;

$id = $args['id'] ?? 0;
$id = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section-customer-reviews reveal-group" data-stagger="150">
    <div class="container">
        <div class="group-title">
            <div class="review-sub-title style-title card reveal">
                <?= $home_sub_title?>
            </div>
            <div class="review-title main-title card reveal">
                <?= $home_title?>
            </div>
            <div class="review-desc main-desc card reveal">
                <?= $home_desc?>

            </div>
        </div>
        <div class="review-list">
            <?php
                $_data = [
                    'loop'       => true,
                    'autoview'   => true,
                    'smallgap'   => 15,
                    'slidesPerGroup' => 1,
                    'centeredSlides' => true,
                ];

                if ( $navigation ) { $_data['navigation'] = true; }
                if ( $pagination ) { $_data['pagination'] = 'bullets'; }

                $swiper_data = json_encode( $_data, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT | JSON_UNESCAPED_UNICODE );
                if ( $swiper_data ) :
            ?>
            <div class="swiper-container">
                <div class="w-swiper swiper">
                    <div class="swiper-wrapper" data-options='<?= $swiper_data ?>'>
                        <?php
                            foreach ( $home_cus_reviews_list as $review ) :
                                $re_title = $review['re_title'] ?? '';
                                $re_desc = $review['re_desc'] ?? '';
                                $re_content  = $review['re_content'] ?? '';
                                $re_hook_image  = $review['re_hook_image'] ?? [];
                                $re_star_image  = $review['re_star_image'] ?? [];
                                $re_cus_image  = $review['re_cus_image'] ?? [];
                                $re_cus_name  = $review['re_cus_name'] ?? '';
                                $re_cus_role  = $review['re_cus_role'] ?? '';
                        ?>
                        <div class="swiper-slide">
                            <div class="review-item card reveal">
                                <div class="review-content">
                                    <div class="content-header">
                                        <div class="content-left">
                                            <span class="review-desc card reveal"> <?= $re_desc?></span>
                                            <div class="hook-image card reveal">
                                                <?= \HD_Helper::attachmentImageHTML( $re_star_image, 'medium' ) ?>
                                            </div>
                                        </div>
                                        <div class="content-right card reveal">
                                            <?= \HD_Helper::attachmentImageHTML( $re_hook_image, 'medium' ) ?>
                                        </div>
                                    </div>
                                    <p class="review-comment card reveal"> <?= $re_content?></p>
                                </div>

                                <div class="review-cus card reveal">
                                    <div class="cus-image card reveal">
                                        <?= \HD_Helper::attachmentImageHTML( $re_cus_image, 'medium' ) ?>
                                    </div>
                                    <div class="cus-info">
                                        <span class="cus-name card reveal"> <?= $re_cus_name?></span>
                                        <span class="cus-role card reveal"> <?= $re_cus_role?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>