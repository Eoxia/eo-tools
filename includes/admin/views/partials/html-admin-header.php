<?php
/**
 * View: header of an EO Tools screen (top bar + page head), same look as EO SEO.
 *
 * @package EoTools
 *
 * @var string $current Current page slug.
 * @var string $title   Title of the screen.
 * @var string $intro   Introduction.
 * @var array  $screens Navigation: slug => array{label: string, count: int}.
 */

use EoTools\Includes\Admin\Eotools_Admin_Ui;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="eot-topbar">
	<div class="eot-topbar__brand">
		<span class="eot-logo dashicons dashicons-admin-tools" aria-hidden="true"></span>
		<span><?php esc_html_e( 'EO Tools', 'eo-tools' ); ?></span>
	</div>
	<?php if ( $screens ) : ?>
		<nav class="eot-topbar__nav" aria-label="<?php esc_attr_e( 'Écrans d\'EO Tools', 'eo-tools' ); ?>">
			<?php foreach ( $screens as $eot_slug => $eot_screen ) : ?>
				<a href="<?php echo esc_url( Eotools_Admin_Ui::page_url( $eot_slug ) ); ?>" class="eot-topbar__link<?php echo $eot_slug === $current ? ' is-current' : ''; ?>"<?php echo $eot_slug === $current ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $eot_screen['label'] ); ?>
					<?php if ( $eot_screen['count'] ) : ?>
						<span class="eot-count"><?php echo esc_html( number_format_i18n( $eot_screen['count'] ) ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>
<div class="eot-pagehead">
	<h1><?php echo esc_html( $title ); ?></h1>
	<?php if ( '' !== $intro ) : ?>
		<p><?php echo esc_html( $intro ); ?></p>
	<?php endif; ?>
</div>
<hr class="wp-header-end" />
