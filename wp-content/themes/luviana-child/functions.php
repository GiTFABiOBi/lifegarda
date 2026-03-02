<?php

// enqueue parent stylesheet
add_action( 'wp_enqueue_scripts', 'luviana_child_wp_enqueue_scripts' );
function luviana_child_wp_enqueue_scripts() {

	$parent_theme = wp_get_theme( get_template() );
	$child_theme = wp_get_theme();

	// Enqueue the parent stylesheet
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css', array(), $parent_theme['Version'] );
	wp_enqueue_style( 'luviana-style', get_stylesheet_uri(), array('parent-style'), $child_theme['Version'] );
	wp_enqueue_style( 'hamburger-style', get_stylesheet_directory_uri().'/hamburgers.min.css' );
	wp_enqueue_style('maplibre-style', '//unpkg.com/maplibre-gl@^5.17.0/dist/maplibre-gl.css');

	// Enqueue the parent rtl stylesheet
	if ( is_rtl() ) {
		wp_enqueue_style( 'parent-style-rtl', get_template_directory_uri() . '/rtl.css', array(), $parent_theme['Version'] );
	}

	// tailwind css
	wp_enqueue_script( 'tw', '//cdn.jsdelivr.net/npm/@tailwindcss/browser@4');
	// libreria maplibre js
	wp_enqueue_script( 'custom', get_stylesheet_directory_uri().'/custom.js', array( 'jquery' ), '1.0', true);
	wp_enqueue_script('maplibre-script', '//unpkg.com/maplibre-gl@^5.17.0/dist/maplibre-gl.js', array(), true);
	
}


// Aggiunge sezioni bg-image nel customizer
function my_customize_register( $wp_customize ) {

	// Image left Menu
	$wp_customize->add_section( 'left_img_menu_section', array(
		'title' => __( 'Image left Menu', 'Luviana_child' ),
		'priority' => 160,
	) );
	// Image right Menu
	$wp_customize->add_section( 'right_img_menu_section', array(
		'title' => __( 'Image right Menu', 'Luviana_child' ),
		'priority' => 170,
	) );


	$wp_customize->add_setting( 'left_img_menu_setting', array(
		'default' => true,
		'transport' => 'refresh',
	) );
	$wp_customize->add_setting( 'right_img_menu_setting', array(
		'default' => true,
		'transport' => 'refresh',
	) );


	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'left_img_menu_setting', array(
		'label'       => esc_html__( 'Add image in left menu', 'Luviana_child' ),
		'section'     => 'left_img_menu_section',
		'settings'    => 'left_img_menu_setting'
	) ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'right_img_menu_setting', array(
		'label'       => esc_html__( 'Add image in right menu', 'Luviana_child' ),
		'section'     => 'right_img_menu_section',
		'settings'    => 'right_img_menu_setting'
	) ) );
}
add_action('customize_register','my_customize_register');



//AGGIUNGE logo a pagina /wp-admin
function my_login_styles() { ?>
	<style type="text/css">
		.login.login-action-login {
			background: #9AD4D6/*#F2FDFF;#649064;*/
		}
		#login #loginform {
			border-radius: 8px;
		}
		#login h1 a, .login h1 a {
			background-image: url(<?= get_home_url() ?>/wp-content/uploads/2026/02/logoNERO.png);
			width: 250px;
			height: 255px;
			background-size: 235px;
		}
		#login #nav, .language-switcher {
			display: none;
		}
		#login #backtoblog {
			padding-left: 0;
			font-size: 20px;
		}
	</style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_styles' );