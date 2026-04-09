<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal;

/**
 * @Block(
 *   id = "presence_block",
 *   admin_label = @Translation("Bloque para la presencia")
 * )
 */
class PresenceBlock extends BlockBase {

  public function build() {

    $data = [];
    $service = Drupal::getContainer()->get('base_structure_service');
    $data["presence_title"] = $service->getConfigText("presence_title");
    $presenceInfoConfig = $service->getConfigText("presence_info");
    $data["presence_info"] = [
      '#type' => 'processed_text',
      '#text' => $presenceInfoConfig['value'],
      '#format' => $presenceInfoConfig['format'],
    ];
    $data["presence_img"] = $service->getConfigURL("presence_img");

    $library['library'][] = 'kreston/presence-styling'; // Cambia el nombre si tienes una librería específica

    return [
      '#theme' => 'presence_block',
      '#data' => $data,
      '#titulo' => $this->t('Presence block'),
      '#attached' => $library,
      '#cache' => [
				'max-age' => 0, 
				'tags' => ['node_list'], 
				'contexts' => ['url.path'], 
			],
    ];

  }
}
