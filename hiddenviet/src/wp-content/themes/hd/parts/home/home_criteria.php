<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'home_criteria' ) {
	return;
}

$home_criteria_list = $args['home_criteria_list'] ?? [];

if ( empty( $home_criteria_list ) ) {
	return;
}

$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-criteria  reveal-group" data-stagger="150">
    <div class="container">
        <div class="wrap-criteria">
            <?php
                foreach ( $home_criteria_list as $criteria ) :
                    $re_icon  = $criteria['re_img'] ?? '';
                    $re_title = $criteria['re_title'] ?? '';
                    $re_desc  = $criteria['re_desc'] ?? '';
            ?>
            <div class="criteria-item">
                <div class="criteria-img card reveal">
                    <?= \HD_Helper::attachmentImageHTML( $re_icon, 'full' ) ?>
                </div>
                <div class="criteria-content">
                    <span class="criteria-title card reveal"><?= $re_title ?></span>
                    <span class="criteria-desc card reveal"><?= $re_desc ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
</section>