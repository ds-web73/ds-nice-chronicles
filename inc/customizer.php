<?php
/**
 * Réglages de l'outil de personnalisation (Apparence > Personnaliser).
 *
 * @package DS_Nice_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valeurs par défaut des réglages.
 *
 * @return array
 */
function ds_nice_chronicles_defaults() {
	return array(
		'ds_nice_chronicles_accent'          => '#1d6b73',
		'ds_nice_chronicles_sidebar_side'    => 'left',
		'ds_nice_chronicles_show_credit'     => true,

		'ds_nice_chronicles_banner_show'     => true,
		'ds_nice_chronicles_banner_title'    => __( 'Hi, welcome to our site', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_banner_subtitle' => get_bloginfo( 'description' ),
		'ds_nice_chronicles_banner_text'     => __( 'Introduce yourself here in a few sentences. This text can be changed in Appearance > Customize > DS Nice Chronicles options > Home banner.', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_banner_btn_text' => __( 'Learn more', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_banner_btn_url'  => '',
		'ds_nice_chronicles_banner_image'    => '',
		'ds_nice_chronicles_banner_fit'      => 'contain',
		'ds_nice_chronicles_banner_position' => 'center',

		'ds_nice_chronicles_features_show'   => true,
		'ds_nice_chronicles_features_title'  => __( 'What we offer', 'ds-nice-chronicles' ),

		'ds_nice_chronicles_posts_show'      => true,
		'ds_nice_chronicles_posts_title'     => __( 'Latest posts', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_posts_count'     => 6,
		'ds_nice_chronicles_home_content'    => false,

		'ds_nice_chronicles_sidebar_posts'   => true,
		'ds_nice_chronicles_sidebar_posts_title' => __( 'Recent posts', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_contact_title'   => __( 'Get in touch', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_contact_text'    => '',
		'ds_nice_chronicles_contact_email'   => '',
		'ds_nice_chronicles_contact_phone'   => '',
		'ds_nice_chronicles_contact_address' => '',
		'ds_nice_chronicles_footer_text'     => '',

		'ds_nice_chronicles_feature1_icon'   => 'regular fa-gem',
		'ds_nice_chronicles_feature1_title'  => __( 'Quality', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature1_text'   => __( 'Describe one of your strengths in two or three sentences.', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature2_icon'   => 'solid fa-paper-plane',
		'ds_nice_chronicles_feature2_title'  => __( 'Responsiveness', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature2_text'   => __( 'Describe one of your strengths in two or three sentences.', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature3_icon'   => 'solid fa-rocket',
		'ds_nice_chronicles_feature3_title'  => __( 'Performance', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature3_text'   => __( 'Describe one of your strengths in two or three sentences.', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature4_icon'   => 'solid fa-signal',
		'ds_nice_chronicles_feature4_title'  => __( 'Follow-up', 'ds-nice-chronicles' ),
		'ds_nice_chronicles_feature4_text'   => __( 'Describe one of your strengths in two or three sentences.', 'ds-nice-chronicles' ),
	);
}

/**
 * Lit un réglage avec sa valeur par défaut.
 *
 * @param string $key Nom du réglage.
 * @return mixed
 */
function ds_nice_chronicles_mod( $key ) {
	$defaults = ds_nice_chronicles_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Réseaux sociaux proposés : clé => array( libellé, classes Font Awesome ).
 *
 * @return array
 */
function ds_nice_chronicles_social_networks() {
	return array(
		'facebook'  => array( 'Facebook', 'brands fa-facebook-f' ),
		'instagram' => array( 'Instagram', 'brands fa-instagram' ),
		'x'         => array( 'X / Twitter', 'brands fa-twitter' ),
		'linkedin'  => array( 'LinkedIn', 'brands fa-linkedin-in' ),
		'youtube'   => array( 'YouTube', 'brands fa-youtube' ),
		'tiktok'    => array( 'TikTok', 'brands fa-tiktok' ),
		'pinterest' => array( 'Pinterest', 'brands fa-pinterest-p' ),
		'github'    => array( 'GitHub', 'brands fa-github' ),
		'mastodon'  => array( 'Mastodon', 'brands fa-mastodon' ),
		'rss'       => array( 'RSS', 'solid fa-rss' ),
	);
}

/**
 * Nettoie une case à cocher.
 *
 * @param mixed $value Valeur.
 * @return bool
 */
function ds_nice_chronicles_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitizes the sidebar side.
 *
 * @param string $value Value.
 * @return string
 */
function ds_nice_chronicles_sanitize_sidebar_side( $value ) {
	return 'right' === $value ? 'right' : 'left';
}

/**
 * Nettoie le cadrage de l'image de bannière.
 *
 * @param string $value Valeur.
 * @return string
 */
function ds_nice_chronicles_sanitize_banner_fit( $value ) {
	return in_array( $value, array( 'cover', 'contain' ), true ) ? $value : 'contain';
}

/**
 * Nettoie la position de l'image de bannière.
 *
 * @param string $value Valeur.
 * @return string
 */
function ds_nice_chronicles_sanitize_banner_position( $value ) {
	return in_array( $value, array( 'top', 'center', 'bottom' ), true ) ? $value : 'center';
}

/**
 * Nettoie une classe d'icône Font Awesome (ex. « solid fa-rocket »).
 *
 * @param string $value Valeur.
 * @return string
 */
function ds_nice_chronicles_sanitize_icon( $value ) {
	return trim( preg_replace( '/[^a-z0-9\- ]/', '', strtolower( (string) $value ) ) );
}

/**
 * Déclare les panneaux, sections et réglages.
 *
 * @param WP_Customize_Manager $wp_customize Gestionnaire.
 */
function ds_nice_chronicles_customize_register( $wp_customize ) {
	require_once get_template_directory() . '/inc/class-ds-nice-chronicles-icon-control.php';

	$d = ds_nice_chronicles_defaults();

	$add_text = function ( $id, $section, $label, $type = 'text', $sanitize = 'sanitize_text_field', $description = '' ) use ( $wp_customize, $d ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $d[ $id ] ) ? $d[ $id ] : '',
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'       => $label,
				'section'     => $section,
				'type'        => $type,
				'description' => $description,
			)
		);
	};

	$wp_customize->add_panel(
		'ds_nice_chronicles',
		array(
			'title'    => __( 'DS Nice Chronicles options', 'ds-nice-chronicles' ),
			'priority' => 30,
		)
	);

	// --- En-tête et couleur.
	$wp_customize->add_section( 'ds_nice_chronicles_header', array( 'title' => __( 'Colour & layout', 'ds-nice-chronicles' ), 'panel' => 'ds_nice_chronicles' ) );

	$wp_customize->add_setting( 'ds_nice_chronicles_accent', array( 'default' => $d['ds_nice_chronicles_accent'], 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'ds_nice_chronicles_accent', array( 'label' => __( 'Accent colour', 'ds-nice-chronicles' ), 'section' => 'ds_nice_chronicles_header' ) ) );

	$wp_customize->add_setting( 'ds_nice_chronicles_sidebar_side', array( 'default' => 'left', 'sanitize_callback' => 'ds_nice_chronicles_sanitize_sidebar_side' ) );
	$wp_customize->add_control(
		'ds_nice_chronicles_sidebar_side',
		array(
			'label'   => __( 'Sidebar position', 'ds-nice-chronicles' ),
			'section' => 'ds_nice_chronicles_header',
			'type'    => 'radio',
			'choices' => array(
				'left'  => __( 'Left', 'ds-nice-chronicles' ),
				'right' => __( 'Right', 'ds-nice-chronicles' ),
			),
		)
	);

	// --- Réseaux sociaux.
	$wp_customize->add_section( 'ds_nice_chronicles_social', array( 'title' => __( 'Social links', 'ds-nice-chronicles' ), 'panel' => 'ds_nice_chronicles', 'description' => __( 'Leave empty to hide an icon.', 'ds-nice-chronicles' ) ) );
	foreach ( ds_nice_chronicles_social_networks() as $key => $network ) {
		$add_text( 'ds_nice_chronicles_social_' . $key, 'ds_nice_chronicles_social', $network[0], 'url', 'esc_url_raw' );
	}

	// --- Bannière.
	$wp_customize->add_section( 'ds_nice_chronicles_banner', array( 'title' => __( 'Home banner', 'ds-nice-chronicles' ), 'panel' => 'ds_nice_chronicles' ) );
	$add_text( 'ds_nice_chronicles_banner_show', 'ds_nice_chronicles_banner', __( 'Show the banner', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );
	$add_text( 'ds_nice_chronicles_banner_title', 'ds_nice_chronicles_banner', __( 'Title', 'ds-nice-chronicles' ), 'textarea', 'sanitize_textarea_field', __( 'Line breaks are kept.', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_banner_subtitle', 'ds_nice_chronicles_banner', __( 'Subtitle', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_banner_text', 'ds_nice_chronicles_banner', __( 'Text', 'ds-nice-chronicles' ), 'textarea', 'wp_kses_post' );
	$add_text( 'ds_nice_chronicles_banner_btn_text', 'ds_nice_chronicles_banner', __( 'Button label', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_banner_btn_url', 'ds_nice_chronicles_banner', __( 'Button link', 'ds-nice-chronicles' ), 'url', 'esc_url_raw' );

	$wp_customize->add_setting( 'ds_nice_chronicles_banner_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ds_nice_chronicles_banner_image', array( 'label' => __( 'Image', 'ds-nice-chronicles' ), 'section' => 'ds_nice_chronicles_banner', 'mime_type' => 'image' ) ) );

	$wp_customize->add_setting( 'ds_nice_chronicles_banner_fit', array( 'default' => $d['ds_nice_chronicles_banner_fit'], 'sanitize_callback' => 'ds_nice_chronicles_sanitize_banner_fit' ) );
	$wp_customize->add_control(
		'ds_nice_chronicles_banner_fit',
		array(
			'label'       => __( 'Image framing', 'ds-nice-chronicles' ),
			'description' => __( '"Whole image" never crops: best for a logo or an illustration.', 'ds-nice-chronicles' ),
			'section'     => 'ds_nice_chronicles_banner',
			'type'        => 'radio',
			'choices'     => array(
				'cover'   => __( 'Fill the frame (the image may be cropped)', 'ds-nice-chronicles' ),
				'contain' => __( 'Whole image (never cropped)', 'ds-nice-chronicles' ),
			),
		)
	);

	$wp_customize->add_setting( 'ds_nice_chronicles_banner_position', array( 'default' => $d['ds_nice_chronicles_banner_position'], 'sanitize_callback' => 'ds_nice_chronicles_sanitize_banner_position' ) );
	$wp_customize->add_control(
		'ds_nice_chronicles_banner_position',
		array(
			'label'           => __( 'Part of the image to keep when cropped', 'ds-nice-chronicles' ),
			'section'         => 'ds_nice_chronicles_banner',
			'type'            => 'select',
			'choices'         => array(
				'top'    => __( 'Top', 'ds-nice-chronicles' ),
				'center' => __( 'Centre', 'ds-nice-chronicles' ),
				'bottom' => __( 'Bottom', 'ds-nice-chronicles' ),
			),
			'active_callback' => function () {
				return 'cover' === ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_fit' );
			},
		)
	);

	// --- Atouts (4 blocs à icône).
	$wp_customize->add_section(
		'ds_nice_chronicles_features',
		array(
			'title'       => __( 'Home features', 'ds-nice-chronicles' ),
			'panel'       => 'ds_nice_chronicles',
			'description' => __( 'Up to 4 blocks. A block is shown when it has a title.', 'ds-nice-chronicles' ),
		)
	);
	$add_text( 'ds_nice_chronicles_features_show', 'ds_nice_chronicles_features', __( 'Show the features', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );
	$add_text( 'ds_nice_chronicles_features_title', 'ds_nice_chronicles_features', __( 'Section title', 'ds-nice-chronicles' ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting(
			"ds_nice_chronicles_feature{$i}_icon",
			array(
				'default'           => isset( $d[ "ds_nice_chronicles_feature{$i}_icon" ] ) ? $d[ "ds_nice_chronicles_feature{$i}_icon" ] : '',
				'sanitize_callback' => 'ds_nice_chronicles_sanitize_icon',
			)
		);
		$wp_customize->add_control(
			new DS_Nice_Chronicles_Icon_Control(
				$wp_customize,
				"ds_nice_chronicles_feature{$i}_icon",
				array(
					/* translators: %d: block number. */
					'label'   => sprintf( __( 'Block %d — icon', 'ds-nice-chronicles' ), $i ),
					'section' => 'ds_nice_chronicles_features',
				)
			)
		);
		/* translators: %d: block number. */
		$add_text( "ds_nice_chronicles_feature{$i}_title", 'ds_nice_chronicles_features', sprintf( __( 'Block %d — title', 'ds-nice-chronicles' ), $i ) );
		/* translators: %d: block number. */
		$add_text( "ds_nice_chronicles_feature{$i}_text", 'ds_nice_chronicles_features', sprintf( __( 'Block %d — text', 'ds-nice-chronicles' ), $i ), 'textarea', 'wp_kses_post' );
		/* translators: %d: block number. */
		$add_text( "ds_nice_chronicles_feature{$i}_url", 'ds_nice_chronicles_features', sprintf( __( 'Block %d — link (optional)', 'ds-nice-chronicles' ), $i ), 'url', 'esc_url_raw' );
	}

	// --- Accueil : articles et contenu.
	$wp_customize->add_section( 'ds_nice_chronicles_home', array( 'title' => __( 'Home posts', 'ds-nice-chronicles' ), 'panel' => 'ds_nice_chronicles' ) );
	$add_text( 'ds_nice_chronicles_home_content', 'ds_nice_chronicles_home', __( 'Show the content of the static front page (if one is set)', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );
	$add_text( 'ds_nice_chronicles_posts_show', 'ds_nice_chronicles_home', __( 'Show the latest posts grid', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );
	$add_text( 'ds_nice_chronicles_posts_title', 'ds_nice_chronicles_home', __( 'Section title', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_posts_count', 'ds_nice_chronicles_home', __( 'Number of posts', 'ds-nice-chronicles' ), 'number', 'absint' );

	// --- Barre latérale : articles récents, contact, pied de page.
	$wp_customize->add_section( 'ds_nice_chronicles_sidebar', array( 'title' => __( 'Sidebar & footer', 'ds-nice-chronicles' ), 'panel' => 'ds_nice_chronicles', 'description' => __( 'Used when the "Sidebar" widget area is empty.', 'ds-nice-chronicles' ) ) );
	$add_text( 'ds_nice_chronicles_sidebar_posts', 'ds_nice_chronicles_sidebar', __( 'Show recent posts', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );
	$add_text( 'ds_nice_chronicles_sidebar_posts_title', 'ds_nice_chronicles_sidebar', __( 'Recent posts title', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_contact_title', 'ds_nice_chronicles_sidebar', __( 'Contact title', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_contact_text', 'ds_nice_chronicles_sidebar', __( 'Contact text', 'ds-nice-chronicles' ), 'textarea', 'wp_kses_post' );
	$add_text( 'ds_nice_chronicles_contact_email', 'ds_nice_chronicles_sidebar', __( 'Email', 'ds-nice-chronicles' ), 'email', 'sanitize_email' );
	$add_text( 'ds_nice_chronicles_contact_phone', 'ds_nice_chronicles_sidebar', __( 'Phone', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_contact_address', 'ds_nice_chronicles_sidebar', __( 'Address', 'ds-nice-chronicles' ), 'textarea', 'sanitize_textarea_field' );
	$add_text( 'ds_nice_chronicles_footer_text', 'ds_nice_chronicles_sidebar', __( 'Footer text', 'ds-nice-chronicles' ), 'textarea', 'wp_kses_post', __( 'Leave empty for "© Year Site name".', 'ds-nice-chronicles' ) );
	$add_text( 'ds_nice_chronicles_show_credit', 'ds_nice_chronicles_sidebar', __( 'Show the theme credit', 'ds-nice-chronicles' ), 'checkbox', 'ds_nice_chronicles_sanitize_checkbox' );

}
add_action( 'customize_register', 'ds_nice_chronicles_customize_register' );

/**
 * Scripts et styles du sélecteur d'icônes (écran Personnaliser uniquement).
 */
function ds_nice_chronicles_customize_controls_assets() {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'ds-nice-chronicles-fontawesome', $uri . '/assets/vendor/fontawesome/css/all.css', array(), '5.15.4' );
	wp_enqueue_style( 'ds-nice-chronicles-customizer-icons', $uri . '/assets/css/customizer-icons.css', array(), DS_NICE_CHRONICLES_VERSION );
	wp_enqueue_script( 'ds-nice-chronicles-customizer-icons', $uri . '/assets/js/customizer-icons.js', array( 'customize-controls', 'jquery' ), DS_NICE_CHRONICLES_VERSION, true );
	wp_localize_script(
		'ds-nice-chronicles-customizer-icons',
		'dsNiceChroniclesIcons',
		array(
			'url'  => $uri . '/assets/data/icons.json?ver=' . DS_NICE_CHRONICLES_VERSION,
			'i18n' => array(
				'choose'   => __( 'Choose an icon', 'ds-nice-chronicles' ),
				'close'    => __( 'Close the list', 'ds-nice-chronicles' ),
				'none'     => __( 'None', 'ds-nice-chronicles' ),
				'loading'  => __( 'Loading icons…', 'ds-nice-chronicles' ),
				'error'    => __( 'The icon list could not be loaded.', 'ds-nice-chronicles' ),
				'noResult' => __( 'No icon matches.', 'ds-nice-chronicles' ),
				/* translators: 1: icons shown, 2: icons found. */
				'count'    => __( '%1$d of %2$d icons', 'ds-nice-chronicles' ),
			),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'ds_nice_chronicles_customize_controls_assets' );
