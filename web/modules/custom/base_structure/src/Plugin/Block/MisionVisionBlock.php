<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\base_structure\Service\BaseStructureService;
use Drupal;
use Drupal\file\Entity\File;
use Drupal\block\Entity\Block;

/**
 * @Block(
 * 	 id = "mision_vision_block",
 * 	 admin_label = @Translation("Bloque para mision y vision")
 * )
 */

class MisionVisionBlock extends BlockBase {

    public function build(){

		$data = [];

		$service = Drupal::getContainer()->get('base_structure_service');

        $data["mission"] = $service->getConfigText("mission");
		$data["mission_img"] = $service->getConfigURL("mission_img");
		$data["vision"] = $service->getConfigText("vision");
		$data["vision_img"] = $service->getConfigURL("vision_img");

		
		$library['library'][] = 'base_structure/mision_vision-styling';

		return [
			'#theme' => 'mision_vision_block',
			'#data' => $data,
			'#titulo' => $this->t('Mision Vision Block'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];
	}
}
