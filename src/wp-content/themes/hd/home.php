<?php
/**
 * The home page template file.
 * http://codex.wordpress.org/Template_Hierarchy
 *
 * @author Gaudev
 */

\defined( 'ABSPATH' ) || die;

// header
get_header( 'blog' );

$object = get_queried_object();

// breadcrumbs
\HD_Helper::blockTemplate( 'parts/blocks/breadcrumbs', [ 'title' => get_the_title( $object ) ] );

/**
 * HOOK: hd_blog_before_action
 */
do_action( 'hd_blog_before_action' );

?>
<section class="section section-page section-blog archive">
    <div class="container flex flex-x">

        <div class="content">
            <h1 class="heading-title" <?= \HD_Helper::microdata( 'headline' ) ?>><?= get_the_title( $object ) ?></h1>
            <?= \HD_Helper::postExcerpt( $object, 'excerpt', null, null ) ?>

            <?php if ( have_posts() ) : ?>
            <div class="posts-list archive-list items-list flex flex-x gap sm-up-1 md-up-2 lg-up-3">
                <?php while ( have_posts() ) : the_post(); ?>
                <div class="cell">
                    <?php \HD_Helper::blockTemplate( 'parts/post/loop', [ 'title_tag' => 'h2' ] ); ?>
                </div>
                <?php endwhile; ?>
            </div>
            <?php \HD_Helper::paginateLinks(); ?>
            <?php else : ?>
            <?php \HD_Helper::blockTemplate( 'parts/blocks/no-results', [], true ); ?>
            <?php endif; ?>
        </div>

        <?php \HD_Helper::blockTemplate('parts/sidebar/posts'); ?>

        <?php
      // HOOK: hd_archive_sidebar_action (giữ nguyên nếu bạn đang dùng hook này)
      do_action( 'hd_archive_sidebar_action' );
    ?>

    </div>
</section>
<?php

/**
 * HOOK: hd_blog_after_action
 */
do_action( 'hd_blog_after_action' );

// footer
get_footer( 'blog' );