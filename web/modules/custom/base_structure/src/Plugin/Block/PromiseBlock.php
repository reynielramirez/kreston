<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal;

/**
 * @Block(
 *   id = "promise_block",
 *   admin_label = @Translation("Bloque para la promesa")
 * )
 */
class PromiseBlock extends BlockBase {

  public function build() {

    $data = [];
    $service = Drupal::getContainer()->get('base_structure_service');
    $data["promise_title"] = $service->getConfigText("promise_title");
    $promiseInfoConfig = $service->getConfigText("promise_info");
    $data["promise_info"] = [
      '#type' => 'processed_text',
      '#text' => $promiseInfoConfig['value'],
      '#format' => $promiseInfoConfig['format'],
    ];
    $data["promise_img"] = $service->getConfigURL("promise_img");

    $library['library'][] = 'kreston/promise-styling'; // Cambia el nombre si tienes una librería específica

    return [
      '#theme' => 'promise_block',
      '#data' => $data,
      '#titulo' => $this->t('Promise block'),
      '#attached' => $library,
      '#cache' => [
				'max-age' => 0, 
				'tags' => ['node_list'], 
				'contexts' => ['url.path'], 
			],
    ];

  }
}
