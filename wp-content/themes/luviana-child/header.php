<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'luviana' ); ?></a>

    <?php
    $sticky_enabled = luviana_sticky_menu_enabled();

    if ( $sticky_enabled ) :
    ?>
    <div class="<?php echo esc_attr(apply_filters('luviana_site_header_container_classes', 'site-header-container '));?>">
    <?php
    endif;


    $links = wp_get_nav_menu_items('lfg-menu');
    $_linkMob = '';
    $_linkDesk = '';
    $ind = 1;
    $uploaddir = wp_get_upload_dir();
    ?>

		<header id="header">
			<nav id="site-navigation">

      <div class="logo-hamb--box">
				<div id="site-name">
          <?php if(get_theme_mod( 'custom_logo' ) !== ''): 
            $_classBW = '';
                  if( is_front_page() || (is_page(228) && is_singular()) || (is_page(20) || is_page(358) || is_page(1029)) ):  $_classBW = 'white'; ?>
                    <a href="<?= esc_url( home_url( '/' ) ) ?>"><img src="<?= esc_url( wp_get_attachment_url(get_theme_mod( 'custom_logo' )) )?>"></a>
                  <?php elseif( (!is_page(228) && is_singular()) ): $_classBW = 'black'; ?>
                    <a href="<?= esc_url( home_url( '/' ) ) ?>"><img src="<?= home_url( 'wp-content/uploads/2026/02/logoNERO2.png' ) ?>"></a>
                  <?php endif; ?>

                <?php else: ?>
                  <?= esc_html(bloginfo('name')); ?>
                <?php endif; ?>
				</div>
				<button class="hamburger hamburger--collapse <?= $_classBW ?>" type="button">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
      </div>

        <div class="boxes">
          <div class="box-left">
            <ul>
              <?php foreach ($links as $link) : ?>
                <li><a href="<?= $link->url ?>"><?= $link->title ?></a></li>
              <?php endforeach; ?>
            </ul>
            <div class="logo-box">
              <img src="<?= esc_url( get_theme_mod( 'left_img_menu_setting' ) )?>">
            </div>
          </div>
          <div class="box-right">
              <img src="<?= esc_url( get_theme_mod('right_img_menu_setting') )?>">
          </div>
        </div>
			</nav>
		</header>

    <?php
    if ( $sticky_enabled ) :
    ?>
    </div>
    <div id="site-header-placeholder"></div>
    <?php
    endif;
    ?>

    <div id="content" class="site-content">