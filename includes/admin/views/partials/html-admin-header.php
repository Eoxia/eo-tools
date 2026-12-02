<?php
/**
 * View: header of an EO Tools screen (top bar + page head), same look as EO SEO.
 *
 * @package EoTools
 *
 * @var string $title   Title of the screen.
 * @var string $intro   Introduction.
 * @var array  $tabs    Tabs of the screen: slug => array{label: string, count?: int}.
 * @var string $page    Page slug the tabs belong to.
 * @var string $current Current tab.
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
	<?php if ( $tabs ) : ?>
		<nav class="eot-topbar__nav" aria-label="<?php echo esc_attr( $title ); ?>">
			<?php foreach ( $tabs as $eot_slug => $eot_tab ) : ?>
				<a href="<?php echo esc_url( Eotools_Admin_Ui::page_url( $page, array( 'tab' => $eot_slug ) ) ); ?>" class="eot-topbar__link<?php echo $eot_slug === $current ? ' is-current' : ''; ?>"<?php echo $eot_slug === $current ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $eot_tab['label'] ); ?>
					<?php if ( ! empty( $eot_tab['count'] ) ) : ?>
						<span class="eot-count"><?php echo esc_html( number_format_i18n( $eot_tab['count'] ) ); ?></span>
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
