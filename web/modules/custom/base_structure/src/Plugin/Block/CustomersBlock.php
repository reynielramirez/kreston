<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\base_structure\Service\BaseStructureService;
use Drupal;
use Drupal\file\Entity\File;
use Drupal\block\Entity\Block;

/**
 * @Block(
 * 	 id = "customers_block",
 * 	 admin_label = @Translation("Bloque para los Clientes")
 * )
 */

class CustomersBlock extends BlockBase {

    public function build(){

		$data = array();
        $language = Drupal::languageManager()->getCurrentLanguage()->getId();

		$node_ids = Drupal::entityQuery('node')
            ->condition('type','customers')
            ->condition('langcode',$language)
            ->condition('status', 1)
            ->accessCheck(FALSE)
			// ->pager(10) paginar por 10
            ->execute();

		if(!empty($node_ids)){
            $nodes = Node::loadMultiple($node_ids);
            foreach ($nodes as $node){
                $data[] = $node->getTranslation($language);
            }
        }

		$library['library'][] = 'base_structure/customers-styling';

		return [
			'#theme' => 'customers_block',
			'#data' => $data,
			'#titulo' => $this->t('Customers Block'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0, 
				'tags' => ['node_list'], 
				'contexts' => ['url.path'], 
			],
		];
	}
}
