<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'about_introduce' ) {
	return;
}

$about_title       = $args['about_title'] ?? '';
$about_sub_title       = $args['about_sub_title'] ?? '';
$about_desc        = $args['about_desc'] ?? '';
$about_sub_desc        = $args['about_sub_desc'] ?? '';
$about_view_more   = $args['about_view_more'] ?? [];
$about_image   = $args['about_image'] ?? [];
$about_back_image   = $args['about_back_image '] ?? [];

$about_number_exp        = $args['about_number_exp'] ?? '';
$about_title_exp        = $args['about_title_exp'] ?? '';
$about_icon_exp   = $args['about_icon_epx'] ?? [];



$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-introduce section-introduce-about">
    <div class="container">
        <div class="wrap-introduce"
            style="background-image:url('https://hiddenviet.com/assets/images/bg_gioithieu.png'); background-size:cover;">
            <div class="introduce-content">
                <span class="introduce-sub-title style-title"><?= $about_sub_title ?></span>
                <span class="introduce-title main-title"><?= $about_title ?></span>
                <span class="introdcue-desc main-desc"><?= $about_desc ?></span>
                <span class="introdcue-sub-desc main-desc"><?= $about_sub_desc ?></span>
                <?php echo \HD_Helper::ACFLink( $about_view_more, 'btn btn-link' ); ?>
            </div>
            <div class="introduce-img about-introduce-img">
                <?= \HD_Helper::attachmentImageHTML( $about_image, 'full' ) ?>
                <div class="exp-content about-exp-content">
                    <div class="exp-img">
                        <?= \HD_Helper::attachmentImageHTML( $about_icon_exp, 'full' ) ?>
                    </div>
                    <span class="exp-number">
                        <?= $about_number_exp ?>
                    </span>
                    <span class="exp-title">
                        <?= $about_title_exp ?>
                    </span>
                </div>
            </div>
        </div>
</section>