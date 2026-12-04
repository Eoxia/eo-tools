<?php
/**
 * Default content of the EO Tools landing templates (Coming soon,
 * Maintenance, 404). Core blocks only: the theme styles them, and the site
 * editor edits them.
 *
 * Variables: $type (landing page type), $texts (title, description).
 *
 * @package EoTools
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"main","style":{"dimensions":{"minHeight":"100vh"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<main class="wp-block-group" style="min-height:100vh;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":120,"align":"center"} /-->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}}} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html( $texts['title'] ); ?></h1>
<!-- /wp:heading -->

<?php echo \EoTools\Includes\Eotools_Landing_Templates::description_to_blocks( $texts['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses-filtered block markup. ?>
<?php if ( '404' === $type ) : ?>

	<?php
	$eo_tools_search_attributes = array(
		'label'       => __( 'Rechercher', 'eo-tools' ),
		'showLabel'   => false,
		'placeholder' => __( 'Rechercher sur le site…', 'eo-tools' ),
		'buttonText'  => __( 'Rechercher', 'eo-tools' ),
	);
	?>
<!-- wp:search <?php echo serialize_block_attributes( $eo_tools_search_attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block attributes JSON. ?> /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l\'accueil', 'eo-tools' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
