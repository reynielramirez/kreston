<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal;

/**
 * @Block(
 *   id = "philosophy_block",
 *   admin_label = @Translation("Bloque para filosofia")
 * )
 */

class PhilosophyBlock extends BlockBase {

	public function build() {

		$data = [];
    	$service = Drupal::getContainer()->get('base_structure_service');
    	$data["philosophy_title"] = $service->getConfigText("philosophy_title");
		$data["philosophy_info"] = $service->getConfigText("philosophy_info");
		$data["philosophy_img"] = $service->getConfigURL("philosophy_img");

		$library['library'][] = 'kreston/philosophy-styling';

		return [
			'#theme' => 'philosophy_block',
			'#data' => $data,
			'#titulo' => $this->t('Philosophy block'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0, 
				'tags' => ['node_list'], 
				'contexts' => ['url.path'], 
			],
		];

	}
}
