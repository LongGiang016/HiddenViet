<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'home_introduce' ) {
	return;
}

$home_title       = $args['home_title'] ?? '';
$home_sub_title       = $args['home_sub_title'] ?? '';
$home_desc        = $args['home_desc'] ?? '';
$home_sub_desc        = $args['home_sub_desc'] ?? '';
$home_view_more   = $args['home_view_more'] ?? [];
$home_image   = $args['home_image'] ?? [];

$home_number_exp        = $args['home_number_exp'] ?? '';
$home_title_exp        = $args['home_title_exp'] ?? '';
$home_icon_exp   = $args['home_icon_epx'] ?? [];



$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-introduce reveal-group" data-stagger="150">
    <div class="container">
        <div class="wrap-introduce">
            <div class="introduce-content">
                <span class="introduce-sub-title style-title card reveal"><?= $home_sub_title ?></span>
                <span class="introduce-title main-title card reveal"><?= $home_title ?></span>
                <span class="introdcue-desc main-desc card reveal"><?= $home_desc ?></span>
                <span class="introdcue-sub-desc main-desc card reveal"><?= $home_sub_desc ?></span>
                <div class="card reveal">
                    <?php echo \HD_Helper::ACFLink( $home_view_more, 'btn btn-link ' ); ?>
                </div>
            </div>
            <div class="introduce-img card reveal">
                <?= \HD_Helper::attachmentImageHTML( $home_image, 'full' ) ?>
                <div class="exp-content">
                    <div class="exp-img">
                        <?= \HD_Helper::attachmentImageHTML( $home_icon_exp, 'full' ) ?>
                    </div>
                    <span class="exp-number">
                        <?= $home_number_exp ?>
                    </span>
                    <span class="exp-title">
                        <?= $home_title_exp ?>
                    </span>
                </div>
            </div>
        </div>
</section>