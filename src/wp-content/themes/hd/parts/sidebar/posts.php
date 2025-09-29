<?php
/**
 * Sidebar for Blog Index & Archives (shared)
 * Path: parts/sidebar/posts.php
 */
\defined('ABSPATH') || die;

$current_cat_id = 0;
if ( is_category() ) {
    $qo = get_queried_object();
    if ( $qo && ! is_wp_error( $qo ) ) {
        $current_cat_id = (int) $qo->term_id;
    }
}


$cats = get_terms([
    'taxonomy'   => 'category',
    'hide_empty' => false,    
    'orderby'    => 'name',
    'order'      => 'ASC',
    // 'parent'   => 0,      
]);
?>
<aside class="sidebar" <?= \HD_Helper::microdata('sidebar') ?>>
    <div class="sidebar-inner">

        <?php if ( ! is_wp_error($cats) && ! empty($cats) ) : ?>
        <div class="widget widget-post-categories">
            <div class="sb-title">Danh mục</div>
            <div class="post-categories-list">
                <!-- single container for easy CSS columns -->
                <?php foreach ( $cats as $cat ) :
            if ( $cat->slug === 'uncategorized' ) continue;
            $link = get_term_link($cat);
            if ( is_wp_error($link) ) continue;
            $is_active = ( $cat->term_id === $current_cat_id ) ? ' is-active' : '';
            $count_txt = '(' . number_format_i18n( (int) $cat->count ) . ')';
          ?>
                <div class="cat-item<?= esc_attr($is_active) ?>">
                    <a class="cat-link" href="<?= esc_url($link) ?>">
                        <span class="cat-name"><?= esc_html($cat->name) ?></span>
                        <span class="cat-count"><?= esc_html($count_txt) ?></span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php
    if ( $current_cat_id ) {
      $children = get_terms([
        'taxonomy'   => 'category',
        'hide_empty' => false, // HIỆN CẢ DANH MỤC CON RỖNG
        'parent'     => $current_cat_id,
        'orderby'    => 'name',
        'order'      => 'ASC',
      ]);
      if ( ! is_wp_error($children) && ! empty($children) ) : ?>
        <div class="widget widget-post-children">
            <div class="sb-subtitle">Danh mục con</div>
            <div class="post-categories-children">
                <?php foreach ($children as $child) :
              $child_link = get_term_link($child);
              if ( is_wp_error($child_link) ) continue;
              $child_count_txt = '(' . number_format_i18n( (int) $child->count ) . ')';
            ?>
                <div class="cat-child-item">
                    <a class="cat-link" href="<?= esc_url($child_link) ?>">
                        <span class="cat-name"><?= esc_html($child->name) ?></span>
                        <span class="cat-count"><?= esc_html($child_count_txt) ?></span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif;
    }
    ?>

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