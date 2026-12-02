<?php
/**
 * View: EO Tools dashboard (state of each tool).
 *
 * @package EoTools
 *
 * @var array $tools State of the tools, see Eotools_Menu::get_dashboard_data().
 */

use EoTools\Includes\Admin\Eotools_Admin_Ui;
use EoTools\Includes\Admin\Eotools_Mcp_Page;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eot_mcp_counts = $tools['mcp']['counts'];
$eot_waiting    = $eot_mcp_counts['pending'] + $eot_mcp_counts['snippets'] + $eot_mcp_counts['elevations'];
?>
<div class="wrap eot-app">
	<?php Eotools_Admin_Ui::header( 'eo-tools', __( 'Tableau de bord', 'eo-tools' ), __( 'Les outils d\'EO Tools et leur état sur ce site.', 'eo-tools' ) ); ?>

	<div class="eot-grid eot-grid--stats">
		<a class="eot-card eot-stat" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( Eotools_Mcp_Page::PAGE_SLUG, array( 'tab' => 'proposals' ) ) ); ?>">
			<span class="eot-stat__label"><span class="eot-dot<?php echo $eot_mcp_counts['pending'] ? ' eot-dot--warning' : ' eot-dot--success'; ?>" aria-hidden="true"></span><?php esc_html_e( 'À valider', 'eo-tools' ); ?></span>
			<span class="eot-stat__value"><?php echo esc_html( number_format_i18n( $eot_mcp_counts['pending'] ) ); ?></span>
			<span class="eot-stat__hint"><?php esc_html_e( 'Propositions de l\'IA en attente', 'eo-tools' ); ?></span>
		</a>
		<a class="eot-card eot-stat" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( Eotools_Mcp_Page::PAGE_SLUG ) ); ?>">
			<span class="eot-stat__label"><span class="eot-dot<?php echo $tools['mcp']['connections'] ? ' eot-dot--success' : ''; ?>" aria-hidden="true"></span><?php esc_html_e( 'Connexions IA', 'eo-tools' ); ?></span>
			<span class="eot-stat__value"><?php echo esc_html( number_format_i18n( $tools['mcp']['connections'] ) ); ?></span>
			<span class="eot-stat__hint"><?php esc_html_e( 'Assistants connectés à votre compte', 'eo-tools' ); ?></span>
		</a>
		<a class="eot-card eot-stat" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( 'eo-tools-landing-pages' ) ); ?>">
			<span class="eot-stat__label"><span class="eot-dot<?php echo $tools['landing']['urgent'] ? ' eot-dot--warning' : ( $tools['landing']['active'] ? ' eot-dot--success' : '' ); ?>" aria-hidden="true"></span><?php esc_html_e( 'Pages d\'atterrissage', 'eo-tools' ); ?></span>
			<span class="eot-stat__value"><?php echo esc_html( number_format_i18n( count( $tools['landing']['active'] ) ) ); ?></span>
			<span class="eot-stat__hint"><?php esc_html_e( 'Pages actives', 'eo-tools' ); ?></span>
		</a>
		<a class="eot-card eot-stat" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( 'eo-tools-404-errors' ) ); ?>">
			<span class="eot-stat__label"><span class="eot-dot<?php echo $tools['errors_404'] ? ' eot-dot--error' : ' eot-dot--success'; ?>" aria-hidden="true"></span><?php esc_html_e( 'Erreurs 404', 'eo-tools' ); ?></span>
			<span class="eot-stat__value"><?php echo esc_html( number_format_i18n( $tools['errors_404'] ) ); ?></span>
			<span class="eot-stat__hint"><?php esc_html_e( 'Adresses introuvables sur 30 jours', 'eo-tools' ); ?></span>
		</a>
	</div>

	<h2 class="eot-subtitle"><?php esc_html_e( 'Outils', 'eo-tools' ); ?></h2>
	<div class="eot-grid eot-grid--tools">

		<section class="eot-card eot-tool">
			<div class="eot-tool__head">
				<span class="eot-tool__icon dashicons dashicons-admin-plugins" aria-hidden="true"></span>
				<h3 class="eot-card__title"><?php esc_html_e( 'MCP – Connecter votre IA', 'eo-tools' ); ?></h3>
			</div>
			<p><?php esc_html_e( 'Votre assistant IA (Claude, ChatGPT…) lit, rédige et audite vos contenus. Tout ce qu\'il change sur le site en ligne attend votre validation.', 'eo-tools' ); ?></p>
			<div class="eot-tool__foot">
				<span class="eot-state">
					<?php if ( ! $tools['mcp']['adapter_ready'] ) : ?>
						<span class="eot-dot eot-dot--warning" aria-hidden="true"></span><?php esc_html_e( 'Mise en place à terminer', 'eo-tools' ); ?>
					<?php elseif ( $eot_waiting ) : ?>
						<span class="eot-dot eot-dot--warning" aria-hidden="true"></span>
						<?php
						/* translators: %d: number of items waiting for a human. */
						echo esc_html( sprintf( _n( '%d élément vous attend', '%d éléments vous attendent', $eot_waiting, 'eo-tools' ), $eot_waiting ) );
						?>
					<?php else : ?>
						<span class="eot-dot eot-dot--success" aria-hidden="true"></span><?php esc_html_e( 'Prêt', 'eo-tools' ); ?>
					<?php endif; ?>
				</span>
				<a class="button button-primary" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( Eotools_Mcp_Page::PAGE_SLUG, $eot_mcp_counts['pending'] ? array( 'tab' => 'proposals' ) : array() ) ); ?>"><?php esc_html_e( 'Ouvrir', 'eo-tools' ); ?></a>
			</div>
		</section>

		<section class="eot-card eot-tool">
			<div class="eot-tool__head">
				<span class="eot-tool__icon dashicons dashicons-welcome-view-site" aria-hidden="true"></span>
				<h3 class="eot-card__title"><?php esc_html_e( 'Pages d\'atterrissage', 'eo-tools' ); ?></h3>
			</div>
			<p><?php esc_html_e( 'Pages Prochainement et Maintenance, écrans de connexion et d\'inscription, page 404 personnalisée.', 'eo-tools' ); ?></p>
			<div class="eot-tool__foot">
				<span class="eot-state">
					<?php if ( $tools['landing']['active'] ) : ?>
						<span class="eot-dot<?php echo $tools['landing']['urgent'] ? ' eot-dot--warning' : ' eot-dot--success'; ?>" aria-hidden="true"></span>
						<?php
						/* translators: %s: list of the active landing pages. */
						echo esc_html( sprintf( __( 'Actives : %s', 'eo-tools' ), implode( ', ', $tools['landing']['active'] ) ) );
						?>
					<?php else : ?>
						<span class="eot-dot" aria-hidden="true"></span><?php esc_html_e( 'Aucune page active', 'eo-tools' ); ?>
					<?php endif; ?>
				</span>
				<a class="button" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( 'eo-tools-landing-pages' ) ); ?>"><?php esc_html_e( 'Ouvrir', 'eo-tools' ); ?></a>
			</div>
		</section>

		<section class="eot-card eot-tool">
			<div class="eot-tool__head">
				<span class="eot-tool__icon dashicons dashicons-warning" aria-hidden="true"></span>
				<h3 class="eot-card__title"><?php esc_html_e( '404-Erreur', 'eo-tools' ); ?></h3>
			</div>
			<p><?php esc_html_e( 'Les adresses introuvables visitées sur votre site, et les redirections pour ne plus perdre ces visiteurs.', 'eo-tools' ); ?></p>
			<div class="eot-tool__foot">
				<span class="eot-state">
					<span class="eot-dot<?php echo $tools['errors_404'] ? ' eot-dot--error' : ' eot-dot--success'; ?>" aria-hidden="true"></span>
					<?php
					echo $tools['errors_404']
						/* translators: %d: number of addresses not found. */
						? esc_html( sprintf( _n( '%d adresse introuvable sur 30 jours', '%d adresses introuvables sur 30 jours', $tools['errors_404'], 'eo-tools' ), $tools['errors_404'] ) )
						: esc_html__( 'Aucune erreur sur 30 jours', 'eo-tools' );
					?>
				</span>
				<a class="button" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( 'eo-tools-404-errors' ) ); ?>"><?php esc_html_e( 'Ouvrir', 'eo-tools' ); ?></a>
			</div>
		</section>

		<section class="eot-card eot-tool">
			<div class="eot-tool__head">
				<span class="eot-tool__icon dashicons dashicons-shield" aria-hidden="true"></span>
				<h3 class="eot-card__title"><?php esc_html_e( 'Gestion des cookies', 'eo-tools' ); ?></h3>
			</div>
			<p><?php esc_html_e( 'Bandeau de consentement, registre des cookies du site et scans pour détecter les nouveaux.', 'eo-tools' ); ?></p>
			<div class="eot-tool__foot">
				<span class="eot-state">
					<?php if ( $tools['cookies']['active'] ) : ?>
						<span class="eot-dot eot-dot--success" aria-hidden="true"></span><?php esc_html_e( 'Bandeau actif', 'eo-tools' ); ?>
					<?php else : ?>
						<span class="eot-dot" aria-hidden="true"></span><?php esc_html_e( 'Bandeau inactif', 'eo-tools' ); ?>
					<?php endif; ?>
				</span>
				<a class="button" href="<?php echo esc_url( Eotools_Admin_Ui::page_url( 'eo-tools-cookies' ) ); ?>"><?php esc_html_e( 'Ouvrir', 'eo-tools' ); ?></a>
			</div>
		</section>

	</div>
</div>
