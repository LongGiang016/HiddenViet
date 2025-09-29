<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'about_experience' ) {
	return;
}

$about_title       = $args['about_title'] ?? '';
$about_sub_title       = $args['about_sub_title'] ?? '';
$about_desc        = $args['about_desc'] ?? '';
$about_sub_desc        = $args['about_sub_desc'] ?? '';
$about_view_more   = $args['about_view_more'] ?? [];
$about_image   = $args['about_image'] ?? [];
$about_list_experience = $args['about_list_experience'] ?? [];





$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-about-experience section-introduce">
    <div class="container">
        <div class="wrap-introduce">
            <div class="introduce-img about-experience-img">
                <?= \HD_Helper::attachmentImageHTML( $about_image, 'full' ) ?>
            </div>
            <div class="introduce-content">
                <span class="introduce-sub-title style-title"><?= $about_sub_title ?></span>
                <span class="introduce-title main-title"><?= $about_title ?></span>
                <span class="introdcue-desc main-desc"><?= $about_desc ?></span>
                <div class="experience-list">
                    <?php
                    foreach ( $about_list_experience as $experience ) :
                        $gr_icon  = $experience['gr_icon'] ?? '';
                        $gr_title = $experience['gr_title'] ?? '';
                        $gr_desc  = $experience['gr_desc'] ?? '';
                    ?>
                    <div class="experience-item">
                        <span class="experience-icon">
                            <?= \HD_Helper::attachmentImageHTML( $gr_icon, 'full' ) ?>
                        </span>
                        <div class="experience-content">
                            <span class="experience-title"><?= $gr_title ?></span>
                            <span class="experience-desc"><?= $gr_desc ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
</section>