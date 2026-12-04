<?php
/**
 * Pattern: Linktree-like page of links.
 *
 * Core blocks only, so the theme styles it (buttons, fonts, colors) and the
 * page stays editable in the native editor. Cards use the "eo-link-card"
 * block style registered by Eotools_Page_Models.
 *
 * @package EoTools
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * One card: an icon, a linked title and a short text.
 *
 * @param string $icon  Core icon name (core/…).
 * @param string $title Card title.
 * @param string $url   Link URL.
 * @param string $text  Short description.
 */
$eo_tools_link_card = static function ( $icon, $title, $url, $text ) {
	?>
<!-- wp:group {"className":"is-style-eo-link-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-eo-link-card"><!-- wp:icon {"icon":"<?php echo esc_attr( $icon ); ?>","style":{"dimensions":{"width":"28px"}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $text ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

	<?php
};
?>
<!-- wp:group {"align":"full","className":"is-style-eo-linktree","layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group alignfull is-style-eo-linktree"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":96,"align":"center"} /-->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}}} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'Présentez votre activité en une ou deux phrases : ce que vous faites et pour qui.', 'eo-tools' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links"><!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook"} /-->

<!-- wp:social-link {"url":"https://www.youtube.com/","service":"youtube"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Prendre rendez-vous', 'eo-tools' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+33000000000"><?php esc_html_e( 'Nous appeler', 'eo-tools' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:contact@exemple.fr"><?php esc_html_e( 'Nous écrire', 'eo-tools' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"},"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size" style="margin-top:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Nos services', 'eo-tools' ); ?></h2>
<!-- /wp:heading -->

<?php
$eo_tools_link_card( 'core/home', __( 'Notre site', 'eo-tools' ), home_url( '/' ), __( 'Découvrez notre activité et nos réalisations.', 'eo-tools' ) );
$eo_tools_link_card( 'core/store', __( 'Boutique en ligne', 'eo-tools' ), home_url( '/' ), __( 'Commandez directement en ligne.', 'eo-tools' ) );
$eo_tools_link_card( 'core/download', __( 'Nos ressources', 'eo-tools' ), home_url( '/' ), __( 'Guides, modèles et documents à télécharger.', 'eo-tools' ) );
?>
<!-- wp:heading {"style":{"typography":{"textAlign":"center"},"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size" style="margin-top:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Nous contacter', 'eo-tools' ); ?></h2>
<!-- /wp:heading -->

<?php
$eo_tools_link_card( 'core/mobile', __( 'Service commercial', 'eo-tools' ), 'tel:+33000000000', __( 'Prénom Nom · 00 00 00 00 00', 'eo-tools' ) );
$eo_tools_link_card( 'core/envelope', __( 'Par e-mail', 'eo-tools' ), 'mailto:contact@exemple.fr', __( 'contact@exemple.fr', 'eo-tools' ) );
$eo_tools_link_card( 'core/map-marker', __( 'Nous rendre visite', 'eo-tools' ), 'https://www.google.com/maps', __( 'Adresse, code postal, ville', 'eo-tools' ) );
?>
</div>
<!-- /wp:group -->
