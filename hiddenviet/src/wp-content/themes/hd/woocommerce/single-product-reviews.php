<?php
/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! comments_open() ) {
	return;
}
$counts  = $product->get_rating_counts();              // [1=>x,2=>y,...]
$total   = array_sum( (array) $counts );
$average = (float) $product->get_average_rating();

$percent = [1=>0,2=>0,3=>0,4=>0,5=>0];
if ($total > 0) {
    foreach ($percent as $star => $v) {
        $c = isset($counts[$star]) ? (int)$counts[$star] : 0;
        $percent[$star] = round($c * 100 / $total);
    }
}

// helper: render sao
function my_render_stars( $score ) {
    $full  = floor($score);
    $half  = ($score - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;

    $html = '';
    for ($i=0;$i<$full;$i++)  $html .= '<i class="wcstar full"></i>';
    if ($half) $html .= '<i class="wcstar half"></i>';
    for ($i=0;$i<$empty;$i++) $html .= '<i class="wcstar"></i>';
    return $html;
}

?>
<div id="reviews" class="woocommerce-Reviews">
    <div class="container">
        <div class="reviews-inner">
            <div class="reviews-head">
                <div class="left">
                    <div class="avg">
                        <span class="avg-number"><?php echo number_format_i18n($average, 1); ?></span>
                        <div class="avg-stars"><?php echo my_render_stars($average); ?></div>
                        <div class="avg-total">
                            <?php echo esc_html( sprintf(_n('%d đánh giá', '%d đánh giá', $total, 'woocommerce'), $total) ); ?>
                        </div>
                    </div>

                    <div class="bars">
                        <?php for ($s=5; $s>=1; $s--): ?>
                        <div class="bar-row">
                            <span class="label"><?php echo $s; ?> sao</span>
                            <span class="bar"><span style="width:<?php echo (int)$percent[$s]; ?>%"></span></span>
                            <span class="val"><?php echo (int)$percent[$s]; ?>%</span>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="right">
                    <div class="right-title">
                        Đánh giá sản phẩm
                    </div>
                    <div class="right-desc main-desc">
                        Chia sẻ suy nghĩ và đánh giá của bạn về sản phẩm
                    </div>
                    <!-- Nút mở modal -->
                    <button type="button" class="btn-open-review btn" id="openReviewBtn">
                        GỬI ĐÁNH GIÁ CỦA BẠN
                    </button>

                    <!-- Modal ẩn -->
                    <div id="reviewModal" class="review-modal" aria-hidden="true" role="dialog" aria-modal="true">
                        <div class="review-modal__dialog" role="document">
                            <div class="review-modal__head">
                                <strong>RATING</strong>
                                <button type="button" class="review-modal__close" id="closeReviewBtn"
                                    aria-label="Đóng">✕</button>
                            </div>
                            <div class="review-modal__body">
                                <?php
                // ==== NGUYÊN FORM GỐC (giữ nguyên logic WooCommerce) ====
                $commenter    = wp_get_current_commenter();
                $comment_form = array(
                    'title_reply'         => have_comments() ? esc_html__( 'Add a review', 'woocommerce' ) : sprintf( esc_html__( 'Be the first to review &ldquo;%s&rdquo;', 'woocommerce' ), get_the_title() ),
                    'title_reply_to'      => esc_html__( 'Leave a Reply to %s', 'woocommerce' ),
                    'title_reply_before'  => '<span id="reply-title" class="comment-reply-title" role="heading" aria-level="3">',
                    'title_reply_after'   => '</span>',
                    'comment_notes_after' => '',
                    'label_submit'        => esc_html__( 'Submit', 'woocommerce' ),
                    'logged_in_as'        => '',
                    'comment_field'       => '',
                );

                $name_email_required = (bool) get_option( 'require_name_email', 1 );
                $fields              = array(
                    'author' => array(
                        'label'        => __( 'Name', 'woocommerce' ),
                        'type'         => 'text',
                        'value'        => $commenter['comment_author'],
                        'required'     => $name_email_required,
                        'autocomplete' => 'name',
                    ),
                    'email'  => array(
                        'label'        => __( 'Email', 'woocommerce' ),
                        'type'         => 'email',
                        'value'        => $commenter['comment_author_email'],
                        'required'     => $name_email_required,
                        'autocomplete' => 'email',
                    ),
                );

                $comment_form['fields'] = array();
                foreach ( $fields as $key => $field ) {
                    $field_html  = '<p class="comment-form-' . esc_attr( $key ) . '">';
                    $field_html .= '<label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] );
                    if ( $field['required'] ) {
                        $field_html .= '&nbsp;<span class="required">*</span>';
                    }
                    $field_html .= '</label><input id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" type="' . esc_attr( $field['type'] ) . '" autocomplete="' . esc_attr( $field['autocomplete'] ) . '" value="' . esc_attr( $field['value'] ) . '" size="30" ' . ( $field['required'] ? 'required' : '' ) . ' /></p>';
                    $comment_form['fields'][ $key ] = $field_html;
                }

                $account_page_url = wc_get_page_permalink( 'myaccount' );
                if ( $account_page_url ) {
                    $comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf( esc_html__( 'You must be %1$slogged in%2$s to post a review.', 'woocommerce' ), '<a href="' . esc_url( $account_page_url ) . '">', '</a>' ) . '</p>';
                }

                if ( wc_review_ratings_enabled() ) {
                    $comment_form['comment_field']  = '<div class="comment-form-rating"><label for="rating" id="comment-form-rating-label">' . esc_html__( 'Your rating', 'woocommerce' ) . ( wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '' ) . '</label><select name="rating" id="rating" required>
                        <option value="">' . esc_html__( 'Rate&hellip;', 'woocommerce' ) . '</option>
                        <option value="5">' . esc_html__( 'Perfect', 'woocommerce' ) . '</option>
                        <option value="4">' . esc_html__( 'Good', 'woocommerce' ) . '</option>
                        <option value="3">' . esc_html__( 'Average', 'woocommerce' ) . '</option>
                        <option value="2">' . esc_html__( 'Not that bad', 'woocommerce' ) . '</option>
                        <option value="1">' . esc_html__( 'Very poor', 'woocommerce' ) . '</option>
                    </select></div>';
                }

                $comment_form['comment_field'] .= '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your review', 'woocommerce' ) . '&nbsp;<span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="8" required></textarea></p>';

                comment_form( apply_filters( 'woocommerce_product_review_comment_form_args', $comment_form ) );
                // ==== HẾT PHẦN FORM ====
                ?>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div id="comments">
            <div class="comment-title">
                Danh sách đánh giá
            </div>
            <?php if ( have_comments() ) : ?>
            <ol class="commentlist">
                <?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
            </ol>

            <?php
			if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
				echo '<nav class="woocommerce-pagination">';
				paginate_comments_links(
					apply_filters(
						'woocommerce_comment_pagination_args',
						array(
							'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
							'next_text' => is_rtl() ? '&larr;' : '&rarr;',
							'type'      => 'list',
						)
					)
				);
				echo '</nav>';
			endif;
			?>
            <?php else : ?>
            <p class="woocommerce-noreviews"><?php esc_html_e( 'There are no reviews yet.', 'woocommerce' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
    </section>