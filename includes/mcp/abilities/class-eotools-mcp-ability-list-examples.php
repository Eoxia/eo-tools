<?php
/**
 * Ability: what the user can ask the AI on this site, in plain words.
 *
 * Same list as the "Que demander à l'IA ?" tab of EO Tools > MCP, limited to
 * what the connected user may do.
 *
 * @package EoTools
 */

namespace EoTools\Includes\Mcp\Abilities;

use EoTools\Includes\Mcp\Eotools_Mcp_Examples;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Eotools_Mcp_Ability_List_Examples extends Eotools_Mcp_Ability {

	public function get_slug() {
		return 'list-examples';
	}

	public function get_label() {
		return __( 'Dire ce que l\'IA peut faire', 'eo-tools' );
	}

	public function get_description() {
		return __( 'Donne des exemples de ce que l\'utilisateur peut vous demander sur ce site, en langage simple, classés par besoin. À appeler quand il demande ce que vous pouvez faire (« Que peux-tu faire pour moi ? », « À quoi sers-tu ? », « Aide-moi à démarrer »), au lieu de lister vos outils. Suivez "how_to_answer" pour répondre.', 'eo-tools' );
	}

	public function get_group() {
		return 'help';
	}

	public function get_risk() {
		return self::RISK_READ;
	}

	public function get_input_schema() {
		return array(
			'type'                 => 'object',
			'properties'           => (object) array(),
			'additionalProperties' => false,
		);
	}

	public function execute( $input ) {
		$topics = array();
		foreach ( Eotools_Mcp_Examples::get_available( true ) as $topic ) {
			$examples = array();
			foreach ( $topic['examples'] as $example ) {
				$examples[] = array(
					'text'   => $example['text'],
					'effect' => $example['effect'],
				);
			}
			$topics[] = array(
				'label'    => $topic['label'],
				'examples' => $examples,
			);
		}

		$result = array(
			'topics'        => $topics,
			'effects'       => array_map(
				function ( $effect ) {
					return $effect['label'] . ' : ' . $effect['description'];
				},
				Eotools_Mcp_Examples::get_effects()
			),
			'how_to_answer' => __( 'Répondez court et sans jargon : une ligne par besoin avec un seul exemple, pas toute la liste ni les noms des outils. Dites ce qui demande une validation et ce qui agit directement. Précisez que ce sont des exemples, puis demandez par quoi commencer. Si l\'utilisateur a parlé d\'un besoin précis, ne donnez que les exemples de ce besoin.', 'eo-tools' ),
		);

		if ( current_user_can( 'manage_options' ) ) {
			$result['examples_url'] = admin_url( 'admin.php?page=eo-tools-mcp&tab=examples' );
		}

		return $result;
	}
}
