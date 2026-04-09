<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal;

/**
 * @Block(
 *   id = "network_block",
 *   admin_label = @Translation("Bloque para network")
 * )
 */

class NetworkBlock extends BlockBase {

	public function build() {

		$data = [];
    	$service = Drupal::getContainer()->get('base_structure_service');
		$data["network_title"] = $service->getConfigText("network_title");
		$data["network_subtitle"] = $service->getConfigText("network_subtitle");
		$data["network_info"] = $service->getConfigText("network_info");
		$data["network_img"] = $service->getConfigURL("network_img");

		$library['library'][] = 'kreston/network-styling';

		return [
			'#theme' => 'network_block',
			'#data' => $data,
			'#titulo' => $this->t('Network block'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0, 
				'tags' => ['node_list'], 
				'contexts' => ['url.path'], 
			],
		];

	}
}
