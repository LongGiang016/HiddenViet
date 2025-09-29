<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'about_achievements' ) {
	return;
}
$about_list_achievement = $args['about_list_achievement'] ?? [];



$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-achievements">
    <div class="container">
        <div class="wrap-achievements">
            <?php
                foreach ( $about_list_achievement as $achievement ) :
                    $gr_icon  = $achievement['gr_icon'] ?? '';
                    $gr_title = $achievement['gr_title'] ?? '';
                    $gr_desc  = $achievement['gr_desc'] ?? '';
            ?>
            <div class="achievement-item">
                <span class="achievement-icon">
                    <?= \HD_Helper::attachmentImageHTML( $gr_icon, 'full' ) ?>
                </span>
                <span class="achievement-title"><?= $gr_title ?></span>
                <span class="achievement-desc"><?= $gr_desc ?></span>
            </div>
            <?php endforeach; ?>
        </div>
</section>