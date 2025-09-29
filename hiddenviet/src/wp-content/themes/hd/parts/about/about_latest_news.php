<?php

\defined( 'ABSPATH' ) || die;

$acf_fc_layout = $args['acf_fc_layout'] ?? '';
if ( $acf_fc_layout !== 'about_latest_news' ) {
    return;
}

$about_title        = $args['about_title'] ?? '';
$about_desc         = $args['about_desc'] ?? '';
$about_category     = $args['about_category'] ?? [];
$about_display_mode = $args['about_display_mode'] ?? 'slider';
$about_number_max   = $args['about_number_max'] ?? 10;
$about_view_more    = $args['about_view_more'] ?? '';
$about_navigation   = $args['about_navigation'] ?? '';
$about_pagination   = $args['about_pagination'] ?? '';

$post_query = \HD_Helper::queryByTerms( $about_category, 'post', 'category', $about_number_max );
$id         = $args['id'] ?? 0;
$id         = substr( md5( $acf_fc_layout . '-' . $id ), 0, 10 );

?>
<section id="section-<?= $id ?>" class="section section-latest-news section-slides">
    <div class="container">

        <div class="group-title">
            <?= $about_title ? '<div class="section-title main-title">' . $about_title . '</div>' : '' ?>
            <?= $about_desc ? '<div class="about-desc main-desc">' . $about_desc . '</div>' : '' ?>
        </div>

        <?php if ( $post_query ) : ?>
        <!-- Slider -->
        <?php if ( $about_display_mode === 'slider' ) : ?>

        <div class="posts-list items-list">
            <?php
                $_data = [
                    'loop'     => true,
                    'autoview' => true,
                    'smallgap'   => 15,
                ];

                if ( $about_navigation ) { $_data['navigation'] = true; }
                if ( $about_pagination ) { $_data['pagination'] = 'bullets'; }

                $swiper_data = json_encode( $_data, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT | JSON_UNESCAPED_UNICODE );
                if ( $swiper_data ) :
            ?>
            <div class="swiper-container">
                <div class="w-swiper swiper">
                    <div class="swiper-wrapper" data-options='<?= $swiper_data ?>'>
                        <?php
                        $i = 0;
                        while ( $post_query?->have_posts() && $i < $about_number_max ) : $post_query->the_post();

                            echo '<div class="swiper-slide">';
                            \HD_Helper::blockTemplate( 'parts/post/loop', [ 'title_tag' => 'h3' ] );
                            echo '</div>';

                            $i ++;
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <!-- List -->
        <?php elseif ( $about_display_mode === 'list' ) :
                if ( $about_number_max > 5 ) { $about_number_max = 5; }
            ?>

        <div class="news-list inspiration-grid">
            <?php
            $i = 0;
            while ( $post_query?->have_posts() && $i < $about_number_max ) : $post_query->the_post();
                $post           = get_post();
                $post_title     = get_the_title( $post->ID );
                $post_title     = ( ! empty( $post_title ) ) ? $post_title : __( '(no title)', TEXT_DOMAIN );
                $post_thumbnail = get_the_post_thumbnail( $post, 'medium', [ 'alt' => \HD_Helper::escAttr( $post_title ) ] );

                $class = ( $i === 0 ) ? ' large' : '';
                ?>
            <div class="item inspiration-card<?= $class ?>">
                <span class="cover">
                    <span class="scale res scale-as">
                        <?= $post_thumbnail ?>
                        <a class="link-cover" href="<?= get_permalink( $post->ID ) ?>"
                            aria-label="<?= \HD_Helper::escAttr( $post_title ) ?>"></a>
                    </span>
                </span>
                <div class="content inspiration-overlay">
                    <a class="title" href="<?= get_permalink( $post->ID ) ?>"
                        aria-label="<?= \HD_Helper::escAttr( $post_title ) ?>"><?= $post_title ?></a>
                    <?= \HD_Helper::loopExcerpt( $post ) ?>
                </div>
            </div>
            <?php $i++;
            endwhile;
            wp_reset_postdata(); ?>
        </div>

        <?php endif; ?>

        <?php endif; ?>

        <!-- <?php echo \HD_Helper::ACFLink( $about_view_more, 'btn-link btn-link-third' ); ?> -->
    </div>
</section>