<?php
/**
 * Custom Single Product Image with Swiper
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product ) {
    return;
}

$attachment_ids = $product->get_gallery_image_ids();
$main_id        = $product->get_image_id();

// Gom ảnh chính + gallery
$images = [];
if ( $main_id ) {
    $images[] = $main_id;
}
if ( $attachment_ids ) {
    $images = array_merge( $images, $attachment_ids );
}

// Nếu không có ảnh thì hiện placeholder
if ( empty( $images ) ) {
    echo wc_get_gallery_image_html( 0, true );
    return;
}

// Data options cho swiper
$_data = [
    'loop'       => true,
    'autoview'   => true,
    'smallgap'   => 15,
    'slidesPerView' => 1,
    'pagination' => false,
    'navigation' => true,
];
$swiper_data = json_encode( $_data, JSON_UNESCAPED_UNICODE );
?>
<div class="section-product-img">
    <div class="container">
        <div class="image-list">
            <div class="product-gallery swiper-container">
                <div class="w-swiper swiper">
                    <div class="swiper-wrapper" data-options='<?= $swiper_data ?>'>
                        <?php foreach ( $images as $img_id ) :
                            $full   = wp_get_attachment_image_url( $img_id, 'full' );
                            $title  = get_the_title( $img_id );
                            $cap    = wp_get_attachment_caption( $img_id ); // caption nếu có
                            $label  = $cap ?: $title;
                        ?>
                        <div class="swiper-slide">
                            <div class="product-image">
                                <a href="<?php echo esc_url($full); ?>" class="pg-lightbox"
                                    data-gallery="product-<?php the_ID(); ?>"
                                    data-title="<?php echo esc_attr($label); ?>">
                                    <?php echo wp_get_attachment_image( $img_id, 'large', false, ['loading'=>'lazy'] ); ?>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Nút điều hướng -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>

                    <!-- Pagination -->
                </div>
            </div>
        </div>
    </div>
</div>