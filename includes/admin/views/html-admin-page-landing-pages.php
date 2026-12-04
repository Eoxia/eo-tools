<?php
/**
 * Landing Pages management admin view.
 *
 * Page contents are edited in the WordPress editor: block templates for
 * Coming soon, Maintenance and 404, synced patterns for the welcome message
 * of the native login and registration screens. This screen holds the
 * toggles and the security settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use EoTools\Includes\Eotools_Landing_Templates;
use EoTools\Includes\Eotools_Login_Screen;

$settings = get_option( 'eo_tools_landing_pages_settings', array() );

$defaults = array(
	'coming_soon' => array(
		'active' => false,
	),
	'maintenance' => array(
		'active' => false,
	),
	'login'       => array(
		'active'                 => false,
		'email_filtering_active' => false,
		'email_rules'            => '',
		'ip_rules'               => array(),
		'log_limit'              => 1000,
	),
	'register'    => array(
		'active'                 => false,
		'inherit_login_rules'    => true,
		'email_filtering_active' => false,
		'email_rules'            => '',
		'ip_rules'               => array(),
	),
	'404'         => array(
		'active' => false,
	),
);

$configs = array();
foreach ( $defaults as $type => $type_defaults ) {
	$configs[ $type ] = isset( $settings[ $type ] ) && is_array( $settings[ $type ] ) ? array_merge( $type_defaults, $settings[ $type ] ) : $type_defaults;
}

$templates_editable = Eotools_Landing_Templates::is_editable();

$pages_data = array(
	'coming_soon' => array(
		'title'       => __( 'Mode Prochainement', 'eo-tools' ),
		'summary'     => __( 'Site en construction : les visiteurs voient une page d\'attente.', 'eo-tools' ),
		'desc'        => __( 'Les visiteurs voient la page « Bientôt disponible » à la place du site en construction. Les administrateurs connectés voient le site.', 'eo-tools' ),
		'icon'        => 'dashicons-clock',
		'color_class' => 'eo-status-coming-soon',
	),
	'maintenance' => array(
		'title'       => __( 'Mode Maintenance', 'eo-tools' ),
		'summary'     => __( 'Site indisponible temporairement (code 503).', 'eo-tools' ),
		'desc'        => __( 'Les visiteurs et les moteurs de recherche sont informés que le site est temporairement indisponible (code 503). Les administrateurs connectés voient le site.', 'eo-tools' ),
		'icon'        => 'dashicons-admin-tools',
		'color_class' => 'eo-status-maintenance',
	),
	'login'       => array(
		'title'       => __( 'Page de connexion', 'eo-tools' ),
		'summary'     => __( 'Page de connexion WordPress aux couleurs du site.', 'eo-tools' ),
		'desc'        => __( 'Habille la page de connexion de WordPress (logo, couleurs et polices du site, message d\'accueil) et applique vos règles de sécurité. Le formulaire reste celui de WordPress : captchas et extensions de sécurité continuent de fonctionner.', 'eo-tools' ),
		'icon'        => 'dashicons-lock',
		'color_class' => 'eo-status-login',
	),
	'register'    => array(
		'title'       => __( 'Page d\'inscription', 'eo-tools' ),
		'summary'     => __( 'Page d\'inscription WordPress aux couleurs du site.', 'eo-tools' ),
		'desc'        => __( 'Habille la page d\'inscription de WordPress et filtre les adresses e-mail et IP autorisées à créer un compte.', 'eo-tools' ),
		'icon'        => 'dashicons-admin-users',
		'color_class' => 'eo-status-register',
	),
	'404'         => array(
		'title'       => __( 'Page 404', 'eo-tools' ),
		'summary'     => __( 'Page affichée quand une adresse n\'existe pas.', 'eo-tools' ),
		'desc'        => __( 'Remplace la page « Page non trouvée » du thème par la page 404 d\'EO Tools, avec une recherche et un lien vers l\'accueil.', 'eo-tools' ),
		'icon'        => 'dashicons-warning',
		'color_class' => 'eo-status-404',
	),
);
?>

<div class="wrap eot-app eo-landing-pages-admin-wrapper">
	<?php \EoTools\Includes\Admin\Eotools_Admin_Ui::header( __( 'Pages d\'atterrissage', 'eo-tools' ), __( 'Contrôlez ce que voient vos visiteurs lorsque votre site est en construction, en maintenance, ou lorsqu\'ils rencontrent des erreurs. Le contenu de ces pages se modifie dans l\'éditeur de WordPress.', 'eo-tools' ) ); ?>

	<?php if ( ! $templates_editable ) : ?>
		<div class="notice notice-info inline">
			<p><?php esc_html_e( 'Votre thème n\'utilise pas l\'éditeur de site : les pages Prochainement, Maintenance et 404 utilisent leur contenu par défaut et ne sont pas modifiables. Elles le deviennent avec un thème à blocs.', 'eo-tools' ); ?></p>
		</div>
	<?php endif; ?>

	<!-- Grille des modes de pages -->
	<div class="eo-lp-grid">
		<?php foreach ( $pages_data as $key => $page ) : ?>
			<?php
				$config      = $configs[ $key ];
				$is_active   = ! empty( $config['active'] );
				$is_login    = in_array( $key, array( 'login', 'register' ), true );
				$preview_url = $is_login ? Eotools_Login_Screen::get_preview_url( $key ) : add_query_arg( 'eo_preview_landing_page', $key, home_url( '/' ) );
				$edit_url    = $is_login ? Eotools_Login_Screen::get_edit_message_url( $key ) : Eotools_Landing_Templates::get_edit_url( $key );
			?>
			<div class="eo-lp-card <?php echo esc_attr( $page['color_class'] ); ?> <?php echo $is_active ? 'active' : ''; ?>" data-type="<?php echo esc_attr( $key ); ?>">
				<div class="eo-lp-card-header">
					<span class="dashicons <?php echo esc_attr( $page['icon'] ); ?> eo-lp-card-icon"></span>
					<div class="eo-lp-toggle-wrapper">
						<label class="eo-lp-switch">
							<input type="checkbox" class="eo-lp-toggle-checkbox" <?php checked( $is_active ); ?> aria-label="<?php echo esc_attr( $page['title'] ); ?>" />
							<span class="eo-lp-slider"></span>
						</label>
						<span class="eo-lp-toggle-label <?php echo $is_active ? 'active' : ''; ?>">
							<?php echo $is_active ? esc_html__( 'ACTIF', 'eo-tools' ) : esc_html__( 'INACTIF', 'eo-tools' ); ?>
						</span>
					</div>
				</div>
				<div class="eo-lp-card-body">
					<h3 class="eo-lp-card-title"><?php echo esc_html( $page['title'] ); ?></h3>
					<p class="eo-lp-card-summary"><?php echo esc_html( $page['summary'] ); ?></p>
					<details class="eo-lp-card-more">
						<summary><?php esc_html_e( 'En savoir plus', 'eo-tools' ); ?></summary>
						<p class="eo-lp-card-desc"><?php echo esc_html( $page['desc'] ); ?></p>
					</details>
					<?php if ( 'register' === $key && ! get_option( 'users_can_register' ) ) : ?>
						<p class="eo-lp-card-warning">
							<?php esc_html_e( 'Les inscriptions sont fermées sur ce site.', 'eo-tools' ); ?>
							<a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>"><?php esc_html_e( 'Ouvrir les inscriptions (Réglages > Général)', 'eo-tools' ); ?></a>
						</p>
					<?php endif; ?>
					<?php if ( $is_login ) : ?>
						<div class="eo-lp-card-sub-toggle" style="margin-top: 15px; display: flex; align-items: center; gap: 8px; padding-top: 10px; border-top: 1px dashed var(--eot-border);">
							<label class="eo-lp-switch" style="width: 34px; height: 18px;">
								<input type="checkbox" class="eo-lp-email-filter-toggle" <?php checked( ! empty( $config['email_filtering_active'] ) ); ?> style="width:0; height:0; opacity:0;" />
								<span class="eo-lp-slider" style="border-radius: 18px;"></span>
							</label>
							<span style="font-size: 11px; font-weight: 600; color: var(--eot-muted);">
								<?php esc_html_e( 'Filtrage e-mails', 'eo-tools' ); ?>
							</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="eo-lp-card-footer">
					<?php if ( $edit_url ) : ?>
						<a href="<?php echo esc_url( $edit_url ); ?>" class="button button-primary eo-lp-card-main-btn" title="<?php echo $is_login ? esc_attr__( 'Modifier le message d\'accueil', 'eo-tools' ) : esc_attr__( 'Modifier dans l\'éditeur de site', 'eo-tools' ); ?>">
							<?php esc_html_e( 'Modifier', 'eo-tools' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $is_login ) : ?>
						<button type="button" class="button eo-lp-edit-btn eo-lp-icon-btn" data-type="<?php echo esc_attr( $key ); ?>" title="<?php esc_attr_e( 'Sécurité', 'eo-tools' ); ?>" aria-label="<?php esc_attr_e( 'Sécurité', 'eo-tools' ); ?>">
							<span class="dashicons dashicons-shield" aria-hidden="true"></span>
						</button>
						<button type="button" class="button eo-lp-style-btn eo-lp-icon-btn" aria-controls="eo-lp-style-panel" title="<?php esc_attr_e( 'Apparence', 'eo-tools' ); ?>" aria-label="<?php esc_attr_e( 'Apparence', 'eo-tools' ); ?>">
							<span class="dashicons dashicons-art" aria-hidden="true"></span>
						</button>
					<?php endif; ?>
					<a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" class="button eo-lp-preview-btn eo-lp-icon-btn" title="<?php esc_attr_e( 'Prévisualiser', 'eo-tools' ); ?>" aria-label="<?php esc_attr_e( 'Prévisualiser', 'eo-tools' ); ?>">
						<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
					</a>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Panneau de sécurité (connexion / inscription) -->
	<div class="eo-lp-editor-panel" style="display: none;">
		<div class="eo-lp-editor-header">
			<h2 class="eo-lp-editor-title">
				<span class="dashicons eo-lp-editor-icon"></span>
				<span class="eo-lp-editor-title-text"><?php esc_html_e( 'Sécurité', 'eo-tools' ); ?></span>
			</h2>
			<button type="button" class="eo-lp-editor-close-btn" aria-label="<?php esc_attr_e( 'Fermer', 'eo-tools' ); ?>">&times;</button>
		</div>

		<form id="eo-lp-editor-form" method="post">
			<input type="hidden" name="type" id="eo-lp-form-type" value="" />

			<div id="eo-lp-login-security-section">
				<h3 style="margin-top: 0; font-size: 16px; color: var(--eot-text); display: flex; align-items: center; gap: 8px;">
					<span class="dashicons dashicons-shield"></span>
					<?php esc_html_e( 'Sécurité & Filtrage', 'eo-tools' ); ?>
				</h3>
				
				<div id="eo-lp-register-inherit-group" style="display: none; background: #fcf9e8; border: 1px solid #f0e2a8; border-radius: var(--eot-radius); padding: 16px; margin-bottom: 20px;">
					<div style="display: flex; align-items: center; justify-content: space-between;">
						<div style="flex: 1;">
							<span style="font-weight: 600; font-size: 13px; color: #8a6d00;">
								<?php esc_html_e( 'Hériter des règles de sécurité de la Connexion', 'eo-tools' ); ?>
							</span>
							<p class="description" style="margin-top: 4px; margin-bottom: 0; color: #8a6d00;">
								<?php esc_html_e( 'Si activé, l\'inscription utilisera exactement les mêmes règles d\'e-mail et d\'IP configurées pour la page de connexion. Désactivez pour personnaliser.', 'eo-tools' ); ?>
							</p>
						</div>
						<label class="eo-lp-switch" style="margin-left: 15px;">
							<input type="checkbox" id="eo-lp-inherit-login-rules" name="inherit_login_rules" value="1" />
							<span class="eo-lp-slider"></span>
						</label>
					</div>
				</div>

				<div id="eo-lp-security-settings-wrapper">
					<div id="eo-lp-register-inherit-banner" style="display: none; background: var(--eot-accent-soft); border: 1px solid var(--eot-border); border-radius: var(--eot-radius); padding: 12px; margin-bottom: 20px; color: var(--eot-text); font-size: 13px;">
						<span class="dashicons dashicons-lock" style="vertical-align: middle; margin-right: 4px;"></span>
						<?php esc_html_e( 'Paramètres en mode lecture seule (hérités).', 'eo-tools' ); ?>
						<a href="#" id="eo-lp-link-to-login" style="color: var(--eot-accent); font-weight: 600; text-decoration: underline;"><?php esc_html_e( 'Modifier les paramètres de la Connexion', 'eo-tools' ); ?></a>
					</div>
					
					<!-- Filtrage E-mails -->
					<div class="eo-lp-security-box" style="background: var(--eot-subtle); border: 1px solid var(--eot-border); border-radius: var(--eot-radius); padding: 16px; margin-bottom: 20px;">
						<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
							<span style="font-weight: 600; font-size: 13px; color: var(--eot-text);">
								<?php esc_html_e( 'Activer le filtrage par adresse e-mail', 'eo-tools' ); ?>
							</span>
							<label class="eo-lp-switch">
								<input type="checkbox" id="eo-lp-email-filtering-active" name="email_filtering_active" value="1" />
								<span class="eo-lp-slider"></span>
							</label>
						</div>
					<div class="eo-lp-form-group eo-lp-email-rules-group" style="display: none;">
						<div style="display:flex; gap:15px;">
							<div style="flex:1;">
								<label for="eo-lp-email-rules-blocked" style="font-weight:600; color:#b91c1c; display:block; margin-bottom:4px;"><?php esc_html_e( 'Interdits', 'eo-tools' ); ?></label>
								<textarea id="eo-lp-email-rules-blocked" rows="3" style="width: 100%; font-family: monospace; border-color: #fecaca; background-color: #fef2f2;" placeholder="*.ru, *.ovh, spammer@gmail.com"></textarea>
								<p class="description" style="font-size:11px; line-height: 1.3;">
									<?php esc_html_e( 'Séparez par des virgules. Ces correspondances seront bloquées (inutile d\'ajouter "!").', 'eo-tools' ); ?>
								</p>
							</div>
							<div style="flex:1;">
								<label for="eo-lp-email-rules-allowed" style="font-weight:600; color:#15803d; display:block; margin-bottom:4px;"><?php esc_html_e( 'Autorisés uniquement', 'eo-tools' ); ?></label>
								<textarea id="eo-lp-email-rules-allowed" rows="3" style="width: 100%; font-family: monospace; border-color: #bbf7d0; background-color: #f0fdf4;" placeholder="@eoxia.com, admin@monsite.fr, @lenomdomaine"></textarea>
								<p class="description" style="font-size:11px; line-height: 1.3;">
									<?php esc_html_e( 'Séparez par des virgules. Si rempli, seuls ces e-mails/domaines pourront se connecter.', 'eo-tools' ); ?>
								</p>
							</div>
						</div>
						<input type="hidden" id="eo-lp-email-rules" name="email_rules" value="" />

						<div class="eo-lp-email-test-wrapper" style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed var(--eot-border); display: flex; align-items: center; gap: 10px;">
							<span style="font-size: 12px; font-weight: 600; color: var(--eot-muted); min-width: 120px;">
								<?php esc_html_e( 'Tester une adresse :', 'eo-tools' ); ?>
							</span>
							<div style="position: relative; flex: 1; display: flex; align-items: center; gap: 10px;">
								<input type="text" id="eo-lp-email-test-input" placeholder="ex: user@eoxia.com" style="flex: 1; height: 32px; font-size: 12px;" />
								<span id="eo-lp-email-test-result" style="font-size: 11px; font-weight: bold; border-radius: 4px; padding: 4px 10px; display: none;"></span>
							</div>
						</div>
					</div>
				</div>

				<!-- Filtrage IP -->
				<div class="eo-lp-security-box" style="background: var(--eot-subtle); border: 1px solid var(--eot-border); border-radius: var(--eot-radius); padding: 16px; margin-bottom: 20px;">
					<h4 style="margin-top: 0; margin-bottom: 12px; font-size: 13px; font-weight: 600; color: var(--eot-text);">
						<?php esc_html_e( 'Contrôle d\'accès par adresses IP / CIDR', 'eo-tools' ); ?>
					</h4>
					<p class="description" style="margin-bottom: 12px;">
						<?php esc_html_e( 'Définissez des règles d\'autorisation ou de blocage d\'adresses IP. Si des règles d\'autorisation existent, seules ces IP pourront se connecter.', 'eo-tools' ); ?>
					</p>
					
					<div class="eo-lp-ip-rules-container">
						<table class="wp-list-table widefat fixed striped eo-lp-ip-rules-table" style="margin-bottom: 12px;">
							<thead>
								<tr>
									<th style="width: 50%; font-weight: 600; padding: 8px 10px;"><?php esc_html_e( 'Adresse IP / CIDR', 'eo-tools' ); ?></th>
									<th style="width: 30%; font-weight: 600; padding: 8px 10px;"><?php esc_html_e( 'Action', 'eo-tools' ); ?></th>
									<th style="width: 20%; text-align: right; font-weight: 600; padding: 8px 10px;"><?php esc_html_e( 'Actions', 'eo-tools' ); ?></th>
								</tr>
							</thead>
							<tbody id="eo-lp-ip-rules-tbody">
								<!-- IP rules will be loaded dynamically here -->
							</tbody>
						</table>
						
						<div class="eo-lp-ip-add-controls" style="display: flex; gap: 10px; align-items: flex-end;">
							<div style="flex: 2; display: flex; flex-direction: column;">
								<label for="eo-lp-new-ip-val" style="font-size: 11px; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e( 'IP ou CIDR (ex: 192.168.1.0/24)', 'eo-tools' ); ?></label>
								<input type="text" id="eo-lp-new-ip-val" placeholder="192.168.1.1" style="height: 32px; font-size: 12px;" />
							</div>
							<div style="flex: 1.5; display: flex; flex-direction: column;">
								<label for="eo-lp-new-ip-action" style="font-size: 11px; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e( 'Règle', 'eo-tools' ); ?></label>
								<select id="eo-lp-new-ip-action" style="height: 32px; font-size: 12px; padding: 0 6px;">
									<option value="allow"><?php esc_html_e( 'Autoriser (Allow)', 'eo-tools' ); ?></option>
									<option value="block"><?php esc_html_e( 'Bloquer (Block)', 'eo-tools' ); ?></option>
								</select>
							</div>
							<button type="button" id="eo-lp-add-ip-rule-btn" class="button button-secondary">
								<?php esc_html_e( 'Ajouter', 'eo-tools' ); ?>
							</button>
						</div>
						
						<input type="hidden" id="eo-lp-ip-rules-hidden" name="ip_rules" value="[]" />
					</div>
				</div>
				</div> <!-- End security settings wrapper -->

				<!-- Limite des logs -->
				<div class="eo-lp-security-box eo-lp-logs-box" style="background: var(--eot-subtle); border: 1px solid var(--eot-border); border-radius: var(--eot-radius); padding: 16px; margin-bottom: 20px;">
					<div style="display: flex; align-items: center; justify-content: space-between;">
						<span style="font-weight: 600; font-size: 13px; color: var(--eot-text);">
							<?php esc_html_e( 'Seuil de purge automatique des logs', 'eo-tools' ); ?>
						</span>
						<input type="number" id="eo-lp-log-limit" name="log_limit" min="1" max="100000" style="width: 100px; height: 32px;" value="1000" />
					</div>
					<p class="description" style="margin-top: 8px; margin-bottom: 0;">
						<?php esc_html_e( 'Nombre maximum de tentatives de connexions à conserver dans le journal (par défaut 1000).', 'eo-tools' ); ?>
					</p>
				</div>

				<!-- Journal de connexion -->
				<div class="eo-lp-security-box eo-lp-logs-box" style="background: #fff; border: 1px solid var(--eot-border); border-radius: var(--eot-radius); padding: 16px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
						<h4 style="margin: 0; font-size: 14px; font-weight: 600; color: var(--eot-text);">
							<?php esc_html_e( 'Journal des tentatives de connexion', 'eo-tools' ); ?>
						</h4>
						<span style="position: relative; display: inline-block;">
							<button type="button" id="eo-lp-clear-logs-btn" class="button button-link-delete" aria-expanded="false" aria-controls="eo-lp-clear-logs-confirm">
								<span class="dashicons dashicons-trash" style="vertical-align: middle; font-size: 16px;"></span>
								<?php esc_html_e( 'Vider le journal', 'eo-tools' ); ?>
							</button>
							<span id="eo-lp-clear-logs-confirm" role="group" hidden style="position: absolute; right: 0; top: calc(100% + 6px); z-index: 10; width: max-content; max-width: 320px; padding: 10px 12px; background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #d63638; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">
								<span style="display: block; margin-bottom: 8px;"><?php esc_html_e( 'Vider l\'historique des tentatives de connexion ? Cette action est irréversible.', 'eo-tools' ); ?></span>
								<button type="button" id="eo-lp-clear-logs-yes" class="button button-link-delete"><?php esc_html_e( 'Oui, vider le journal', 'eo-tools' ); ?></button>
								<button type="button" id="eo-lp-clear-logs-no" class="button"><?php esc_html_e( 'Annuler', 'eo-tools' ); ?></button>
							</span>
						</span>
					</div>
					<p id="eo-lp-clear-logs-feedback" role="status" style="margin: 0 0 12px;" hidden></p>
					
					<div class="eo-lp-logs-table-wrapper" style="max-height: 300px; overflow-y: auto; border: 1px solid var(--eot-border); border-radius: var(--eot-radius-small);">
						<table class="wp-list-table widefat fixed striped eo-lp-logs-table" style="border: none;">
							<thead>
								<tr>
									<th style="font-weight: 600; font-size: 11px; padding: 8px;"><?php esc_html_e( 'Date', 'eo-tools' ); ?></th>
									<th style="font-weight: 600; font-size: 11px; padding: 8px;"><?php esc_html_e( 'IP', 'eo-tools' ); ?></th>
									<th style="font-weight: 600; font-size: 11px; padding: 8px;"><?php esc_html_e( 'Identifiant', 'eo-tools' ); ?></th>
									<th style="font-weight: 600; font-size: 11px; padding: 8px;"><?php esc_html_e( 'Statut', 'eo-tools' ); ?></th>
									<th style="font-weight: 600; font-size: 11px; padding: 8px;"><?php esc_html_e( 'Navigateur', 'eo-tools' ); ?></th>
								</tr>
							</thead>
							<tbody id="eo-lp-logs-tbody">
								<tr>
									<td colspan="5" style="text-align: center; padding: 20px; color: var(--eot-muted);">
										<?php esc_html_e( 'Chargement des données...', 'eo-tools' ); ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Pied de formulaire -->
			<div class="eo-lp-editor-footer">
				<div class="eo-lp-editor-status-text"></div>
				<button type="submit" id="eo-lp-save-btn" class="button button-primary button-large">
					<?php esc_html_e( 'Enregistrer les paramètres', 'eo-tools' ); ?>
				</button>
			</div>
		</form>
	</div>

	<!-- Apparence des écrans de connexion et d'inscription (wp-login.php) -->
	<?php
	$login_style  = Eotools_Login_Screen::get_style();
	$theme_accent = Eotools_Login_Screen::get_theme_accent();
	$style_saved  = isset( $_GET['eo_login_style'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	?>
	<div id="eo-lp-style-panel" class="eo-lp-style-panel eot-card" <?php echo $style_saved ? '' : 'hidden'; ?>>
		<div class="eo-lp-style-panel__head">
			<h2>
				<span class="dashicons dashicons-art" aria-hidden="true"></span>
				<?php esc_html_e( 'Apparence des pages de connexion et d\'inscription', 'eo-tools' ); ?>
			</h2>
			<button type="button" class="eo-lp-editor-close-btn eo-lp-style-close" aria-label="<?php esc_attr_e( 'Fermer', 'eo-tools' ); ?>">&times;</button>
		</div>

		<?php if ( $style_saved ) : ?>
			<div class="notice notice-success inline"><p><?php esc_html_e( 'Apparence enregistrée.', 'eo-tools' ); ?></p></div>
		<?php endif; ?>

		<form class="eo-lp-style-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="<?php echo esc_attr( Eotools_Login_Screen::STYLE_ACTION ); ?>" />
			<?php wp_nonce_field( Eotools_Login_Screen::STYLE_ACTION ); ?>

			<div class="eo-lp-style-layout">
				<div class="eo-lp-style-fields">
					<p class="description"><?php esc_html_e( 'Les deux pages partagent la même apparence. Laissez une couleur vide pour reprendre celle de votre thème.', 'eo-tools' ); ?></p>

					<div class="eo-lp-style-field">
						<label for="eo-login-style-accent"><?php esc_html_e( 'Couleur principale (fond et bouton)', 'eo-tools' ); ?></label>
						<input type="text" id="eo-login-style-accent" class="eo-lp-color" name="eo_login_style[accent]" value="<?php echo esc_attr( $login_style['accent'] ); ?>" data-var="--eo-login-accent" data-fallback="<?php echo esc_attr( $theme_accent ? $theme_accent : '#3858e9' ); ?>" />
						<span class="eo-lp-style-hint">
							<?php
							echo $theme_accent
								/* translators: %s: color code. */
								? esc_html( sprintf( __( 'Vide : couleur du thème (%s).', 'eo-tools' ), $theme_accent ) )
								: esc_html__( 'Vide : bleu par défaut, votre thème ne définit pas de couleur de bouton.', 'eo-tools' );
							?>
						</span>
					</div>

					<div class="eo-lp-style-field">
						<label for="eo-login-style-accent-text"><?php esc_html_e( 'Texte du bouton', 'eo-tools' ); ?></label>
						<input type="text" id="eo-login-style-accent-text" class="eo-lp-color" name="eo_login_style[accent_text]" value="<?php echo esc_attr( $login_style['accent_text'] ); ?>" data-var="--eo-login-accent-text" data-fallback="auto" />
						<span class="eo-lp-style-hint"><?php esc_html_e( 'Vide : blanc ou noir selon la couleur principale.', 'eo-tools' ); ?></span>
					</div>

					<fieldset class="eo-lp-style-field">
						<legend><?php esc_html_e( 'Fond de la page', 'eo-tools' ); ?></legend>
						<label><input type="radio" name="eo_login_style[background]" value="gradient" <?php checked( 'gradient', $login_style['background'] ); ?> /> <?php esc_html_e( 'Dégradé', 'eo-tools' ); ?></label>
						<label><input type="radio" name="eo_login_style[background]" value="solid" <?php checked( 'solid', $login_style['background'] ); ?> /> <?php esc_html_e( 'Couleur unie', 'eo-tools' ); ?></label>
					</fieldset>

					<div class="eo-lp-style-field">
						<label for="eo-login-style-card"><?php esc_html_e( 'Fond de la carte', 'eo-tools' ); ?></label>
						<input type="text" id="eo-login-style-card" class="eo-lp-color" name="eo_login_style[card]" value="<?php echo esc_attr( $login_style['card'] ); ?>" data-var="--eo-login-card" data-default-color="#ffffff" />
					</div>

					<div class="eo-lp-style-field">
						<label for="eo-login-style-text"><?php esc_html_e( 'Texte de la carte', 'eo-tools' ); ?></label>
						<input type="text" id="eo-login-style-text" class="eo-lp-color" name="eo_login_style[text]" value="<?php echo esc_attr( $login_style['text'] ); ?>" data-var="--eo-login-text" data-default-color="#1d2327" />
					</div>

					<div class="eo-lp-style-field">
						<label for="eo-login-style-radius"><?php esc_html_e( 'Arrondi de la carte', 'eo-tools' ); ?> <output for="eo-login-style-radius"><?php echo esc_html( $login_style['radius'] ); ?></output> px</label>
						<input type="range" id="eo-login-style-radius" name="eo_login_style[radius]" min="0" max="40" step="2" value="<?php echo esc_attr( $login_style['radius'] ); ?>" />
					</div>

					<?php if ( current_user_can( 'edit_css' ) ) : ?>
						<details class="eo-lp-style-field eo-lp-style-css" <?php echo '' !== $login_style['css'] ? 'open' : ''; ?>>
							<summary><?php esc_html_e( 'CSS personnalisé', 'eo-tools' ); ?></summary>
							<textarea id="eo-login-style-css" name="eo_login_style[css]" rows="6" spellcheck="false" placeholder="body.login { --eo-login-card-radius: 8px; }"><?php echo esc_textarea( $login_style['css'] ); ?></textarea>
							<p class="eo-lp-style-hint">
								<?php esc_html_e( 'Ajouté après les styles d\'EO Tools, uniquement sur ces deux pages. Variables disponibles :', 'eo-tools' ); ?>
								<code>--eo-login-accent</code> <code>--eo-login-accent-text</code> <code>--eo-login-card</code> <code>--eo-login-text</code> <code>--eo-login-card-radius</code> <code>--eo-login-radius</code> <code>--eo-login-font</code>
							</p>
						</details>
					<?php endif; ?>
				</div>

				<div class="eo-lp-style-preview-wrap">
					<span class="eo-lp-style-preview-label"><?php esc_html_e( 'Aperçu', 'eo-tools' ); ?></span>
					<div class="eo-lp-style-preview <?php echo 'solid' === $login_style['background'] ? 'is-solid' : ''; ?>" aria-hidden="true">
						<div class="eo-lp-style-preview__card">
							<strong class="eo-lp-style-preview__site"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong>
							<span class="eo-lp-style-preview__label"><?php esc_html_e( 'Identifiant ou adresse e-mail', 'eo-tools' ); ?></span>
							<span class="eo-lp-style-preview__input"></span>
							<span class="eo-lp-style-preview__label"><?php esc_html_e( 'Mot de passe', 'eo-tools' ); ?></span>
							<span class="eo-lp-style-preview__input"></span>
							<span class="eo-lp-style-preview__button"><?php esc_html_e( 'Se connecter', 'eo-tools' ); ?></span>
							<span class="eo-lp-style-preview__links"><?php esc_html_e( 'Mot de passe oublié ?', 'eo-tools' ); ?></span>
						</div>
					</div>
					<a class="eo-lp-style-preview-open" href="<?php echo esc_url( Eotools_Login_Screen::get_preview_url( 'login' ) ); ?>" target="_blank"><?php esc_html_e( 'Voir la vraie page (après enregistrement)', 'eo-tools' ); ?></a>
				</div>
			</div>

			<div class="eo-lp-style-actions">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Enregistrer l\'apparence', 'eo-tools' ); ?></button>
				<button type="submit" name="reset" value="1" class="button button-link"><?php esc_html_e( 'Revenir aux couleurs du thème', 'eo-tools' ); ?></button>
			</div>
		</form>
	</div>

	<!-- Modèles de pages (pages WordPress éditées avec l'éditeur natif) -->
	<h2 class="eot-subtitle"><?php esc_html_e( 'Modèles de pages', 'eo-tools' ); ?></h2>
	<?php if ( isset( $_GET['eo_page_trashed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only. ?>
		<?php if ( '1' === $_GET['eo_page_trashed'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success inline is-dismissible"><p>
				<?php esc_html_e( 'La page a été mise à la corbeille.', 'eo-tools' ); ?>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_status=trash&post_type=page' ) ); ?>"><?php esc_html_e( 'Voir la corbeille', 'eo-tools' ); ?></a>
			</p></div>
		<?php else : ?>
			<div class="notice notice-error inline is-dismissible"><p><?php esc_html_e( 'La page n\'a pas pu être mise à la corbeille.', 'eo-tools' ); ?></p></div>
		<?php endif; ?>
	<?php endif; ?>
	<div class="eot-grid eot-grid--tools">
		<?php foreach ( \EoTools\Includes\Eotools_Page_Models::get_models() as $model_key => $model ) : ?>
			<?php $model_pages = \EoTools\Includes\Eotools_Page_Models::get_model_pages( $model_key ); ?>
			<div class="eot-card eot-tool eo-lp-model">
				<div class="eot-card__head">
					<h3 class="eot-card__title"><?php echo esc_html( $model['title'] ); ?></h3>
					<details class="eo-lp-card-more">
						<summary><?php esc_html_e( 'En savoir plus', 'eo-tools' ); ?></summary>
						<p><?php echo esc_html( $model['description'] ); ?></p>
					</details>
				</div>
				<div class="eo-lp-model-actions">
					<?php if ( \EoTools\Includes\Eotools_Page_Models::has_blank_template() ) : ?>
						<a class="button button-primary" href="<?php echo esc_url( \EoTools\Includes\Eotools_Page_Models::get_create_url( $model_key, true ) ); ?>"><?php esc_html_e( 'Créer une page', 'eo-tools' ); ?></a>
						<a class="button" href="<?php echo esc_url( \EoTools\Includes\Eotools_Page_Models::get_create_url( $model_key ) ); ?>"><?php esc_html_e( 'Créer avec l\'en-tête et le pied de page du site', 'eo-tools' ); ?></a>
					<?php else : ?>
						<a class="button button-primary" href="<?php echo esc_url( \EoTools\Includes\Eotools_Page_Models::get_create_url( $model_key ) ); ?>"><?php esc_html_e( 'Créer une page', 'eo-tools' ); ?></a>
					<?php endif; ?>
				</div>

				<?php if ( $model_pages ) : ?>
					<ul class="eo-lp-model-pages">
						<?php foreach ( $model_pages as $model_page ) : ?>
							<?php
							$page_status = get_post_status( $model_page );
							$page_title  = get_the_title( $model_page ) ? get_the_title( $model_page ) : __( '(sans titre)', 'eo-tools' );
							$is_blank    = \EoTools\Includes\Eotools_Page_Models::BLANK_TEMPLATE === get_page_template_slug( $model_page );
							?>
							<li class="eo-lp-model-page">
								<span class="dashicons dashicons-admin-links eo-lp-model-page__icon" aria-hidden="true"></span>
								<div class="eo-lp-model-page__main">
									<a class="eo-lp-model-page__title" href="<?php echo esc_url( get_edit_post_link( $model_page ) ); ?>"><?php echo esc_html( $page_title ); ?></a>
									<span class="eo-lp-model-page__meta">
										<span class="eo-lp-status eo-lp-status--<?php echo esc_attr( $page_status ); ?>"><?php echo esc_html( get_post_status_object( $page_status )->label ); ?></span>
										<?php
										/* translators: %s: date of the last change. */
										echo esc_html( sprintf( __( 'Modifiée le %s', 'eo-tools' ), get_the_modified_date( '', $model_page ) ) );
										?>
										<?php if ( $is_blank ) : ?>
											· <?php esc_html_e( 'sans en-tête ni pied de page', 'eo-tools' ); ?>
										<?php endif; ?>
									</span>
								</div>
								<div class="eo-lp-model-page__actions">
									<a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $model_page ) ); ?>"><?php esc_html_e( 'Modifier', 'eo-tools' ); ?></a>
									<a class="button button-small" href="<?php echo esc_url( 'publish' === $page_status ? get_permalink( $model_page ) : get_preview_post_link( $model_page ) ); ?>" target="_blank"><?php echo 'publish' === $page_status ? esc_html__( 'Voir', 'eo-tools' ) : esc_html__( 'Prévisualiser', 'eo-tools' ); ?></a>
									<?php if ( current_user_can( 'delete_post', $model_page->ID ) ) : ?>
										<details class="eo-lp-confirm">
											<summary class="button button-small button-link-delete" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: page title. */ __( 'Supprimer « %s »', 'eo-tools' ), $page_title ) ); ?>">
												<span class="dashicons dashicons-trash" aria-hidden="true"></span>
											</summary>
											<form class="eo-lp-confirm__box" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
												<p><?php echo esc_html( sprintf( /* translators: %s: page title. */ __( 'Mettre « %s » à la corbeille ?', 'eo-tools' ), $page_title ) ); ?></p>
												<input type="hidden" name="action" value="<?php echo esc_attr( \EoTools\Includes\Eotools_Page_Models::TRASH_ACTION ); ?>" />
												<input type="hidden" name="page_id" value="<?php echo esc_attr( $model_page->ID ); ?>" />
												<?php wp_nonce_field( \EoTools\Includes\Eotools_Page_Models::TRASH_ACTION . '_' . $model_page->ID ); ?>
												<button type="submit" class="button button-small button-link-delete"><?php esc_html_e( 'Oui, mettre à la corbeille', 'eo-tools' ); ?></button>
											</form>
										</details>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="eot-muted"><?php esc_html_e( 'Aucune page créée pour l\'instant. Le modèle est aussi proposé dans Pages > Ajouter, catégorie « EO Tools ».', 'eo-tools' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

</div>

<script type="text/javascript">
	// Local data configuration passed to JS
	window.eoLandingPagesConfig = <?php echo wp_json_encode( array_merge( $configs, array( 'homeUrl' => home_url() ) ) ); ?>;
</script>
