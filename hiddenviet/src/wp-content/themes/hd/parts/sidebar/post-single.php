<?php
/**
 * Sidebar for Blog Index & Archives (shared)
 * Path: parts/sidebar/posts.php
 */
\defined('ABSPATH') || die;

?>
<aside class="sidebar" <?= \HD_Helper::microdata('sidebar') ?>>
    <div class="sidebar-inner">


        <?php
    // ===== Latest Articles (4 posts) =====
    $exclude_ids = [];
    if ( is_singular() ) {
      $exclude_ids[] = get_the_ID();
    }

    $latest = new WP_Query([
      'post_type'           => 'post',
      'posts_per_page'      => 4,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
      'post_status'         => 'publish',
      'post__not_in'        => $exclude_ids,
    ]);

    if ( $latest->have_posts() ) : ?>
        <div class="widget widget-latest-articles">
            <div class="sb-heading">LATEST ARTICLES</div>
            <div class="latest-list">
                <?php while ( $latest->have_posts() ) : $latest->the_post();
            $link  = get_permalink();
            $title = get_the_title();
            $thumb = get_the_post_thumbnail( null, 'thumbnail', [ 'class' => 'thumb-img', 'loading' => 'lazy' ] );
            if ( ! $thumb ) { $thumb = '<span class="thumb-img no-thumb"></span>'; }
          ?>
                <a class="latest-item" href="<?= esc_url($link) ?>">
                    <span class="latest-thumb"><?= $thumb ?></span>
                    <span class="latest-title"><?= esc_html($title) ?></span>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
        <?php wp_reset_postdata(); ?>
        <?php endif; ?>
        <!-- ===== /Latest Articles ===== -->

    </div>
</aside>