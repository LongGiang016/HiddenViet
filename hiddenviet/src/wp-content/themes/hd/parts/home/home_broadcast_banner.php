<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'home_broadcast_banner' ) {
	return;
}

$home_full_width      = $args['home_full_width'] ?? true;
$home_navigation      = $args['home_navigation'] ?? false;
$home_pagination      = $args['home_pagination'] ?? false;
$home_gap             = $args['home_gap'] ?? false;
$home_heading_tag     = $args['home_heading_tag'] ?? 'h3';
$home_banner_repeater = $args['home_banner_repeater'] ?? [];

if ( empty( $home_banner_repeater ) ) {
	return;
}

$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );
$full_class = $home_full_width ? ' full' : '';

$destinations = get_terms([
        'taxonomy'   => 'destination',
        'hide_empty' => false,
        'parent'     => 0, 
]);

$activities = get_terms([
        'taxonomy'   => 'activity',
        'hide_empty' => false,
]);

?>
<section id="section-<?= $id ?>" class=" all_banner_slide_home">
    <div class="container<?= $full_class ?>">
        <?php
        $swiper_css = 'swiper';
        $swiper_css = $home_gap ? $swiper_css . ' swiper-gap' : $swiper_css;

		$_data = [
			'loop'       => true,
			'autoview'   => true,
			'smallgap'   => 30,
		];

		if ( $home_gap ) { $_data['gap'] = true; }
		if ( $home_navigation ) { $_data['navigation'] = false; }
		if ( $home_pagination ) { $_data['pagination'] = 'bullets'; }

		$swiper_data = json_encode( $_data, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT | JSON_UNESCAPED_UNICODE );
		if ( $swiper_data ) :

		?>
        <div class="swiper-container">
            <div class="w-swiper <?= $swiper_css ?>">
                <div class="swiper-wrapper" data-options='<?= $swiper_data ?>'>
                    <?php
					$i = 0;
					foreach ( $home_banner_repeater as $banner_id => $banner ) :
						$re_img     = $banner['re_img'] ?? 0;
						$re_title   = $banner['re_title'] ?? '';
                        $re_sub_title   = $banner['re_sub_title'] ?? '';
						$re_desc    = $banner['re_desc'] ?? '';
						$re_link    = $banner['re_link'] ?? [];
					?>
                    <div class="swiper-slide">

                        <div class="all_img_content_slide_banner">
                            <div class="img_slide_banner">
                                <?= \HD_Helper::attachmentImageHTML( $re_img, 'medium' ) ?>
                            </div>
                            <div class="cover-content">
                                <?= '<' . $home_heading_tag . ' class="broadcast-title">' . $re_title . '</' . $home_heading_tag . '>' ?>
                                <?= '<' . $home_heading_tag . ' class="broadcast-title">' . $re_sub_title . '</' . $home_heading_tag . '>' ?>
                                <?= $re_desc ? '<div class="broadcast-desc">' . $re_desc . '</div>' : '' ?>
                                <?= \HD_Helper::ACFLink( $re_link, 'broadcast-link' ) ?>
                                <!-- <?= \HD_Helper::ACFLinkLabel( $re_link, 'broadcast-link' ) ?> -->
                            </div>
                        </div>
                    </div>
                    <?php $i++; endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php
$sel_dest = isset($_GET['dest']) ? absint($_GET['dest']) : 0;
$sel_work = isset($_GET['work']) ? absint($_GET['work']) : 0;
$sel_date = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : '';
?>
<section class="section search-banner">
    <div class="container">
        <form action="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>" method="get">
            <!-- Destination -->
            <div class="field">
                <div class="title-field">
                    <i class="fa-light fa-location-dot"></i>
                    <span><strong>Destination</strong></span>
                </div>
                <select name="dest">
                    <option value=""><?php esc_html_e('Destination', 'yourtext'); ?></option>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?php echo esc_attr($d->term_id); ?>" <?php selected($sel_dest, $d->term_id); ?>>
                        <?php echo esc_html($d->name); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Activities -->
            <div class="field">
                <div class="title-field">
                    <i class="fa-thin fa-person-walking"></i>
                    <span><strong>Activities</strong></span>
                </div>
                <select name="work">
                    <option value=""><?php esc_html_e('All Activities', 'yourtext'); ?></option>
                    <?php foreach ($activities as $w): ?>
                    <option value="<?php echo esc_attr($w->term_id); ?>" <?php selected($sel_work, $w->term_id); ?>>
                        <?php echo esc_html($w->name); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Departure Date (giữ lại nếu cần dùng tiếp) -->
            <div class="field">
                <div class="title-field">
                    <i class="fa-light fa-calendar-days"></i>
                    <span><strong>Departure date</strong></span>
                </div>
                <input type="date" name="date" value="<?php echo esc_attr($sel_date); ?>">
            </div>

            <div class="field">
                <div class="title-field">
                    <i class="fa-light fa-user"></i>
                    <span><strong>Number of passengers</strong></span>
                </div>
                <input type="number" name="pax" min="1" placeholder="2 passengers">
            </div>

            <div class="field field-submit">
                <button type="submit" class="button"><?php esc_html_e('Search', 'yourtext'); ?></button>
            </div>
        </form>
    </div>
</section>