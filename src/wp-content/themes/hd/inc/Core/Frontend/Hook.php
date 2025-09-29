<?php

namespace HD\Core\Frontend;

use HD\Utilities\Traits\Singleton;

\defined( 'ABSPATH' ) || die;

/**
 * Hook Class
 *
 * @author Gaudev
 */
final class Hook {
	use Singleton;

	/* ---------- CONSTRUCT ----------------------------------------------- */

	private function init(): void {

		// -----------------------------------------------
		// wp_head
		// -----------------------------------------------
		add_action( 'wp_head', [ $this, 'wp_head_action' ], 1 );
		add_action( 'wp_head', [ $this, 'other_head_action' ], 10 );
		add_action( 'wp_head', [ $this, 'external_fonts_action' ], 11 );

		// -----------------------------------------------
		// hd_header_before_action
		// -----------------------------------------------
		add_action( 'hd_header_before_action', [ $this, 'skip_to_content_link_action' ], 2 );
		add_action( 'hd_header_before_action', [ $this, 'off_canvas_menu_action' ], 11 );

		// -----------------------------------------------
		// hd_header_action
		// -----------------------------------------------
		add_action( 'hd_header_action', [ $this, 'construct_header_action' ], 10 );

		add_action( 'masthead', [ $this, '_masthead_top_header' ], 12 );
		add_action( 'masthead', [ $this, '_masthead_header' ], 13 );
		//add_action( 'masthead', [ $this, '_masthead_bottom_header' ], 14 );
		add_action( 'masthead', [ $this, '_masthead_custom' ], 98 );

		// -----------------------------------------------
		// hd_header_after_action
		// -----------------------------------------------

		// -----------------------------------------------
		// hd_site_content_before_action
		// -----------------------------------------------

		// -----------------------------------------------
		// wp_footer
		// -----------------------------------------------
		add_action( 'wp_footer', [ $this, 'wp_footer_action' ], 32 );
		add_action( 'wp_footer', [ $this, 'wp_footer_custom_js_action' ], 99 );

		// -----------------------------------------------
		// hd_footer_after_action
		// -----------------------------------------------

		// -----------------------------------------------
		// hd_footer_action
		// -----------------------------------------------
		add_action( 'hd_footer_action', [ $this, 'construct_footer_action' ], 10 );

		add_action( 'construct_footer', [ $this, '_construct_footer_cta' ], 10 );
		add_action( 'construct_footer', [ $this, '_construct_footer_columns' ], 11 );
		add_action( 'construct_footer', [ $this, '_construct_footer_credit' ], 12 );
		add_action( 'construct_footer', [ $this, '_construct_footer_custom' ], 98 );

		// -----------------------------------------------
		// hd_footer_before_action
		// -----------------------------------------------

		// -----------------------------------------------
		// hd_site_content_after_action
		// -----------------------------------------------

		// -----------------------------------------------
		// wp_enqueue_scripts
		// -----------------------------------------------
		add_action( 'wp_enqueue_scripts', [ $this, 'custom_css_action' ], 99 );

		// --------------------------------------------------
		// enqueue_assets_extra
		// --------------------------------------------------
		add_action( 'enqueue_assets_extra', static function () {} );

		// --------------------------------------------------
		// `template-page-home.php` file
		// --------------------------------------------------
		add_action( 'enqueue_assets_template_page_home', static function () {
			$version = \HD_Helper::version();

			\HD_Asset::enqueueStyle( 'home-css', ASSETS_URL . 'css/components/home.css', [ 'index-css' ], $version );
			\HD_Asset::enqueueScript( 'home-js', ASSETS_URL . 'js/components/home.js', [ 'index-js' ], $version, true, [ 'module', 'defer' ] );
		} );
		// --------------------------------------------------
		add_action( 'enqueue_assets_single_product', [ $this, 'enqueue_product_lightbox' ], 10 );
	}

	/* -------------------------------------------------------------------- */
	/* ---------- PUBLIC -------------------------------------------------- */
	/* -------------------------------------------------------------------- */

	public function wp_head_action(): void {
		//echo '<meta name="viewport" content="user-scalable=yes, width=device-width, initial-scale=1.0, maximum-scale=2.0, minimum-scale=1.0" />';
		echo '<meta name="viewport" content="width=device-width, initial-scale=1.0" />';

		if ( is_singular() && pings_open() ) {
			printf( '<link rel="pingback" href="%s" />', esc_url( get_bloginfo( 'pingback_url' ) ) );
		}
	}

	// -----------------------------------------------

	public function other_head_action(): void {
		// manifest.json
		if ( is_file( ABSPATH . 'manifest.json' ) ) {
			printf( '<link rel="manifest" href="%s" />', esc_url( home_url( 'manifest.json' ) ) );
		}

		// Theme color
		$theme_color = \HD_Helper::getThemeMod( 'theme_color_setting' );
		if ( $theme_color ) {
			printf( '<meta name="theme-color" content="%s" />', \HD_Helper::escAttr( $theme_color ) );
		}
	}

	// -----------------------------------------------

	public function external_fonts_action(): void {
		echo <<<HTML
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&family=Arizonia&display=swap" rel="stylesheet">
    HTML;
	}

	// -----------------------------------------------

	public function skip_to_content_link_action(): void {
		printf(
			'<a class="screen-reader-text skip-link" href="#site-content" title="%1$s">%2$s</a>',
			esc_attr__( 'Skip to content', TEXT_DOMAIN ),
			esc_html__( 'Skip to content', TEXT_DOMAIN )
		);
	}

	// -----------------------------------------------

	public function off_canvas_menu_action(): void {
		\HD_Helper::blockTemplate( 'parts/blocks/off-canvas' );
	}

	// -----------------------------------------------

	public function construct_header_action(): void {
		/**
		 * @see self::_masthead_top_header - 12
		 * @see self::_masthead_header - 13
		 * @see self::_masthead_bottom_header - 14
		 * @see self::_masthead_custom - 98
		 */
		do_action( 'masthead' );
	}

	// -----------------------------------------------

	public function _masthead_top_header(): void {
		$header_broadcast = \HD_Helper::getField( 'header_broadcast', 'option' );
		$gr_content       = $header_broadcast['gr_content'] ?? '';

		// Header Hotline
		$header_hotline = \HD_Helper::getField( 'header_hotline', 'option' );
		$gr_icon        = $header_hotline['gr_icon'] ?? '';
		$gr_hotline     = $header_hotline['gr_hotline'] ?? '';
		$gr_hotline_txt = $header_hotline['gr_hotline_txt'] ?? $gr_hotline;

		// Header gmail
		$header_gmail = \HD_Helper::getField( 'header_gmail', 'option' );
		$gr_gmail_icon      = $header_gmail['gr_icon'] ?? '';
		$gr_gmail     = $header_gmail['gr_gmail'] ?? '';
		$gr_gmail_txt = $header_gmail['gr_gmail_txt'] ?? $gr_gmail;

        if ( empty( $gr_content ) ) {
            return;
        }
        ?>
<div class="header-broadcast">
    <div class="container">
        <div class="flex flex-x gap">
            <div class="cell auto left">
                <?= $gr_content ?>
            </div>
            <div class="cell right flex flex-x gap">
                <?php if ( $gr_hotline ) : ?>
                <a class="header-item  hotline" href="tel:<?= $gr_hotline ?>"
                    title="<?= esc_attr( $gr_hotline_txt ) ?>">
                    <?= $gr_icon ?>
                    <span><?= $gr_hotline_txt ?></span>
                </a>
                <?php endif; ?>
                <?php if ( $gr_gmail ) : ?>
                <a class="header-item gmail" href="mailto:<?= $gr_gmail ?>" title="<?= esc_attr( $gr_gmail_txt ) ?>">
                    <?= $gr_gmail_icon ?>
                    <span><?= $gr_gmail_txt ?></span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
	}

	// -----------------------------------------------

	public function _masthead_header(): void {
		$header_hotline = \HD_Helper::getField( 'header_hotline', 'option' );
		$gr_icon        = $header_hotline['gr_icon'] ?? '';
		$gr_hotline     = $header_hotline['gr_hotline'] ?? '';
		$gr_hotline_txt = $header_hotline['gr_hotline_txt'] ?? $gr_hotline;

		// Header icon  hotline
		$header_icon_hotline = \HD_Helper::getField( 'header_ic_hotline', 'option' );
		$gr_img      = $header_icon_hotline['gr_img'] ?? '';
		$gr_icon_hotline     = $header_icon_hotline['gr_hotline'] ?? '';
		$gr_icon_hotline_txt = $header_icon_hotline['gr_hotline_txt'] ?? $gr_hotline;
		//\HD_Helper::iconImageHTML( $gr_img );

		?>
<div id="masthead" class="masthead">
    <div class="container">
        <?php echo \HD_Helper::doShortcode( 'off_canvas_button', [ 'hide_if_desktop' => 1 ] ); ?>
        <div class="header-logo flex flex-x">
            <?php echo \HD_Helper::siteTitleOrLogo(); ?>
            <nav class="nav" id="main-nav">
                <?php
                    echo \HD_Helper::doShortcode( 'horizontal_menu', [
	                    'location'    => 'main-nav',
	                    'extra_class' => 'main-nav',
                    ] );
                    ?>
            </nav>
            <div class="button-header">
                <?php echo \HD_Helper::doShortcode( 'dropdown_search' ); ?>
                <div class="button-contact">
                    <a href="">
                        <?= \HD_Helper::iconImageHTML( $gr_img ); ?>
                        <span><?= $gr_icon_hotline_txt ?></span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<?php
	}

	// -----------------------------------------------


	public function _masthead_custom(): void {}

	// -----------------------------------------------

	public function wp_footer_action(): void {
		if ( apply_filters( 'hd_back_to_top_filter', true ) ) {
			echo apply_filters(
				'hd_back_to_top_output_filter',
				sprintf(
					'<a title="%1$s" aria-label="%1$s" rel="nofollow" href="#" class="back-to-top toTop" data-scroll-speed="%2$s" data-scroll-start="%3$s">%4$s</a>',
					esc_attr__( 'Scroll back to top', TEXT_DOMAIN ),
					absint( apply_filters( 'hd_back_to_top_scroll_speed_filter', 400 ) ),
					absint( apply_filters( 'hd_back_to_top_scroll_start_filter', 300 ) ),
					'<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 24 24"><g fill="none"><path d="M8.47 4.22a.75.75 0 0 0 0 1.06L15.19 12l-6.72 6.72a.75.75 0 1 0 1.06 1.06l7.25-7.25a.75.75 0 0 0 0-1.06L9.53 4.22a.75.75 0 0 0-1.06 0z" fill="currentColor"></path></g></svg>'
				)
			);
		}
	}

	// -----------------------------------------------

	public function construct_footer_action(): void {
		/**
		 * @see self::_construct_footer_cta - 10
		 * @see self::_construct_footer_columns - 11
		 * @see self::_construct_footer_credit - 12
		 * @see self::_construct_footer_custom - 32
		 */
		do_action( 'construct_footer' );
	}

	// -----------------------------------------------

	public function _construct_footer_cta(): void {
		$footer_banner = \HD_Helper::getField( 'footer_cta_button', 'option' );
		$footer_newsletter = \HD_Helper::getField( 'footer_newsletter', 'option' );

		$gr_content    = $footer_banner['gr_content'] ?? '';
		$gr_title    = $footer_banner['gr_title'] ?? '';
		$gr_image    = $footer_banner['gr_image'] ?? '';
		$newsletter_email = $footer_newsletter['newsletter_email'] ?? 0;

		if ( empty( $gr_content ) ) {
			return;
		}

		?>
<div class="section footer-cta-section">
    <div class="container">
        <div class="cta-wrap">
            <div class="cta-content">
                <span class="cta-title main-title">
                    <?= $gr_title ?>
                </span>
                <span class="cta-desc main-desc">
                    <?= $gr_content ?>
                </span>
                <?= $newsletter_email ? \HD_Helper::doShortcode( 'contact-form-7', [ 'id' => $newsletter_email ] ) : '' ?>
            </div>
            <div class="cta-image">
                <?= \HD_Helper::attachmentImageHTML( $gr_image, 'medium' ) ?>
            </div>
        </div>
    </div>
</div>
<?php
	}

	// -----------------------------------------------

	public function _construct_footer_columns(): void {
		$footer_menu1 = \HD_Helper::getField( 'footer_menu1', 'option' );
		$footer_menu3 = \HD_Helper::getField( 'footer_menu3', 'option' );

		$footer_newsletter = \HD_Helper::getField( 'footer_newsletter', 'option' );
		$footer_infomation = \HD_Helper::getField( 'footer_infomation', 'option' );

		$main_hotline = \HD_Helper::getField( 'main_hotline', 'option' );
		$gr_icon        = $main_hotline['gr_icon'] ?? '';
		$gr_hotline     = $main_hotline['gr_hotline'] ?? '';
		$gr_hotline_txt = $main_hotline['gr_hotline_txt'] ?? '';

		$main_gmail = \HD_Helper::getField( 'main_gmail', 'option' );
		$gr_gmail_icon        = $main_gmail['gr_icon'] ?? '';
		$gr_gmail     = $main_gmail['gr_gmail'] ?? '';
		$gr_gmail_txt = $main_gmail['gr_gmail_txt'] ?? '';

		$main_address = \HD_Helper::getField( 'main_address', 'option' );
		$gr_address_icon = $main_address['gr_icon'] ?? '';
		$gr_address_txt = $main_address['gr_address_txt'] ?? '';

		$sub_address = \HD_Helper::getField( 'sub_address', 'option' );
		$gr_sub_address_txt = $sub_address['gr_address_txt'] ?? '';



		?>
<div id="footer-columns" class="footer-columns">
    <div class="row-2">
        <div class="container flex flex-x gap">
            <div class="cell cell-menu flex flex-x gap">
                <div class="menu-info">
                    <?php echo \HD_Helper::siteTitleOrLogo(); ?>
                    <p class="footer-title">Follows us </p>
                    <?php echo \HD_Helper::doShortcode( 'social_menu' ); ?>
                </div>
                <?php
						foreach ( [ $footer_menu1, $footer_menu3 ] as $key => $menu ) :
							$gr_title = $menu['gr_title'] ?? '';
							$gr_menu = $menu['gr_menu'] ?? '';
							?>
                <div class="menu-<?= $key ?>">
                    <?php echo ! empty( $gr_title ) ? '<p class="footer-title">' . esc_html( $gr_title ) . '</p>' : ''; ?>
                    <?php echo ! empty( $gr_menu ) ? '<div class="footer-menu">' . wp_nav_menu( [ 'menu' => $gr_menu, 'echo' => false ] ) . '</div>' : ''; ?>
                </div>
                <?php endforeach; ?>

                <div class="menu-contact">
                    <p class="footer-title">Contact information </p>
                    <div class="footer-menu ">
                        <ul class="menu menu-contact">
                            <li>
                                <a href="">
                                    <?= $gr_address_icon ?>
                                    <span><?= $gr_address_txt ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="">
                                    <?= $gr_address_icon ?>
                                    <span><?= $gr_sub_address_txt ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="">
                                    <?= $gr_icon ?>
                                    <span><?= $gr_hotline_txt ?></span>
                                </a>
                            </li>

                            <li>
                                <a href="">
                                    <?= $gr_gmail_icon ?>
                                    <span><?= $gr_gmail_txt ?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
	}

	// -----------------------------------------------

	public function _construct_footer_credit(): void {
		?>
<div id="footer-credit" class="footer-credit">
    <div class="container flex flex-x gap">
        <?php
				$footer_credit = \HD_Helper::getThemeMod( 'footer_credit_setting' );
				$footer_credit = ! empty( $footer_credit ) ? esc_html( $footer_credit ) : '&copy; ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. ' . esc_html__( 'Powered by HD Agency', TEXT_DOMAIN );
				?>
        <div class="cell auto left">
            <p class="copyright"><?php echo apply_filters( 'hd_footer_credit_filter', $footer_credit ); ?></p>
        </div>
        <div class="cell right">
            <ul>
                <li>
                    Website Terms of Use
                </li>
                <li>
                    Privacy policy
                </li>
            </ul>
        </div>
    </div>
</div>
<?php
	}

	// -----------------------------------------------

	public function _construct_footer_custom(): void {}

	// -----------------------------------------------

	public function wp_footer_custom_js_action(): void {
		ob_start();

		//-------------------------------------------------
		// Single page
		//-------------------------------------------------

		if ( is_single() && $ID = get_the_ID() ) :
			?>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    let postID = <?= $ID ?>;
    const dateEl = document.querySelector('section.singular .meta > .date');
    const viewsEl = document.querySelector('section.singular .meta > .views');

    if (typeof window.hdConfig !== 'undefined') {
        const endpointURL = window.hdConfig.restApiUrl + 'single/track_views';
        try {
            const resp = await fetch(endpointURL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': window.hdConfig.restToken,
                },
                body: JSON.stringify({
                    id: postID
                })
            });
            const json = await resp.json();
            if (json.success) {
                if (dateEl) dateEl.textContent = json.date;
                if (viewsEl) viewsEl.textContent = json.views;
            }
        } catch (err) {}
    }
});
</script>
<?php endif;

		$content = ob_get_clean();
		if ( $content ) {
			echo \HD_Helper::JSMinify( $content, true );
		}
	}

	// -----------------------------------------------

	public function custom_css_action(): void {
		$css = new \HD_CSS();

		//-------------------------------------------------
		// Breadcrumb
		//-------------------------------------------------

		$object = get_queried_object();

		$breadcrumb_max     = \HD_Helper::getThemeMod( 'breadcrumb_max_height_setting', 0 );
		$breadcrumb_min     = \HD_Helper::getThemeMod( 'breadcrumb_min_height_setting', 0 );
		$breadcrumb_bgcolor = \HD_Helper::getThemeMod( 'breadcrumb_bgcolor_setting' );

		if ( $breadcrumb_max > 0 || $breadcrumb_min > 0 || $breadcrumb_bgcolor ) {
			$css->set_selector( '.section.section-breadcrumb' );
		}

		$breadcrumb_min && $css->add_property( 'min-height', $breadcrumb_min . 'px !important' );
		$breadcrumb_max && $css->add_property( 'max-height', $breadcrumb_max . 'px !important' );
		$breadcrumb_bgcolor && $css->add_property( 'background-color', $breadcrumb_bgcolor . ' !important' );

		$breadcrumb_title_color = \HD_Helper::getField( 'breadcrumb_title_color', $object ) ?: \HD_Helper::getThemeMod( 'breadcrumb_color_setting' );

		if ( $breadcrumb_title_color ) {
			$css->set_selector( '.section.section-breadcrumb .breadcrumb-title' )
			    ->add_property( 'color', $breadcrumb_title_color . ' !important' );
		}

		//-------------------------------------------------
		// Header
		//-------------------------------------------------

		$header_broadcast = \HD_Helper::getField( 'header_broadcast', 'option' );
		$gr_bgcolor       = $header_broadcast['gr_bgcolor'] ?? '';
		$gr_color         = $header_broadcast['gr_color'] ?? '';

		if ( $gr_bgcolor ) {
			$css->set_selector( '.header-broadcast' )
                ->add_property( 'background-color', $gr_bgcolor . ' !important' );
		}

		if ( $gr_color ) {
			$css->set_selector( '.header-broadcast' )
			    ->add_property( 'color', $gr_color . ' !important' );

			$css->set_selector( '.header-broadcast a' )
			    ->add_property( 'color', $gr_color . ' !important' );
		}

		//-------------------------------------------------
		// Header
		//-------------------------------------------------

		$footer_cta = \HD_Helper::getField( 'footer_cta_button', 'option' );
		$gr_bgcolor = $footer_cta['gr_bgcolor'] ?? '';
		$gr_color   = $footer_cta['gr_color'] ?? '';

		if ( $gr_bgcolor ) {
			$css->set_selector( '.footer-cta-section' )
			    ->add_property( 'background-color', $gr_bgcolor . ' !important' );
		}

		if ( $gr_color ) {
			$css->set_selector( '.footer-cta-section' )
			    ->add_property( 'color', $gr_color . ' !important' );

			$css->set_selector( '.footer-cta-section a' )
			    ->add_property( 'color', $gr_color . ' !important' );
		}

		// -----------------------------------------------

		$css_output = $css->css_output();
		if ( $css_output ) {
			\HD_Asset::inlineStyle( 'index-css', $css_output );
		}
	}

	// -----------------------------------------------
	public function enqueue_product_lightbox(): void {
	// Nạp CSS/JS GLightbox từ CDN (có thể thay bằng file local nếu bạn muốn)
	\HD_Asset::enqueueStyle(
		'glightbox',
		'https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css',
		[],
		'3.3.0'
	);

	\HD_Asset::enqueueScript(
		'glightbox',
		'https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js',
		[],
		'3.3.0',
		true
	);

	\HD_Asset::inlineScript(
		'glightbox',
		<<<'JS'
document.addEventListener('DOMContentLoaded', function(){
  GLightbox({
    selector: '.pg-lightbox',
    loop: true,
    touchNavigation: true,
    zoomable: true,
    moreText: '' // hide "More"
  });
});
JS,
		'after'
	);
}
}