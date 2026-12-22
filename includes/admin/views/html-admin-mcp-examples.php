<?php
/**
 * "Que demander à l'IA ?" tab of EO Tools > MCP: examples to copy, grouped by need.
 *
 * @package EoTools
 *
 * @var bool $adapter_ready Whether MCP Adapter is active.
 */

use EoTools\Includes\Admin\Eotools_Admin_Ui;
use EoTools\Includes\Admin\Eotools_Mcp_Page;
use EoTools\Includes\Mcp\Eotools_Mcp_Examples;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$example_topics  = Eotools_Mcp_Examples::get_available();
$example_effects = Eotools_Mcp_Examples::get_effects();
?>
<p class="eo-mcp-intro"><?php esc_html_e( 'Copiez une phrase, collez-la dans votre IA et remplacez ce qui est entre crochets. Ce ne sont que des idées : parlez-lui avec vos mots.', 'eo-tools' ); ?></p>

<?php if ( ! $adapter_ready ) : ?>
	<p class="eo-mcp-status is-warning">
		<span class="dashicons dashicons-warning"></span>
		<span>
			<?php esc_html_e( 'Votre IA n\'est pas encore reliée à ce site.', 'eo-tools' ); ?>
			<a href="<?php echo esc_url( Eotools_Admin_Ui::page_url( Eotools_Mcp_Page::PAGE_SLUG, array( 'tab' => 'setup' ) ) ); ?>"><?php esc_html_e( 'Terminer la mise en place', 'eo-tools' ); ?></a>
		</span>
	</p>
<?php endif; ?>

<?php if ( ! $example_topics ) : ?>
	<p class="eo-mcp-soon"><?php esc_html_e( 'Aucun exemple à afficher : tout est désactivé dans l\'onglet Permissions.', 'eo-tools' ); ?></p>
<?php else : ?>
	<dl class="eo-mcp-effects">
		<?php foreach ( $example_effects as $effect => $effect_data ) : ?>
			<div>
				<dt><span class="eo-mcp-effect is-<?php echo esc_attr( $effect ); ?>"><?php echo esc_html( $effect_data['label'] ); ?></span></dt>
				<dd><?php echo esc_html( $effect_data['description'] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>

	<div class="eo-mcp-examples">
		<?php foreach ( $example_topics as $topic ) : ?>
			<section class="eo-mcp-card eo-mcp-topic">
				<h2><span class="dashicons dashicons-<?php echo esc_attr( $topic['icon'] ); ?>" aria-hidden="true"></span><?php echo esc_html( $topic['label'] ); ?></h2>
				<ul>
					<?php foreach ( $topic['examples'] as $example ) : ?>
						<li>
							<p><?php echo esc_html( $example['text'] ); ?></p>
							<div class="eo-mcp-example-footer">
								<span class="eo-mcp-effect is-<?php echo esc_attr( $example['effect'] ); ?>"><?php echo esc_html( $example_effects[ $example['effect'] ]['label'] ); ?></span>
								<button type="button" class="button button-small" data-eo-mcp-copy="<?php echo esc_attr( $example['text'] ); ?>" aria-live="polite"><?php esc_html_e( 'Copier', 'eo-tools' ); ?></button>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
