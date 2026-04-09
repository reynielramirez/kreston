<?php

namespace Drupal\base_structure\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Drupal\comment\Entity\Comment;
use Drupal\base_structure\Service\BaseStructureService;
use Drupal\contact\Entity\Message;
use Drupal\contact\Entity\ContactForm;
use Drupal\block\Entity\Block;
use Drupal;
use Drupal\Core\Url;

class BaseStructureController extends ControllerBase {

	public function getHome() {

		return [
			'#titulo' => $this->t('Home View'),
			'#cache' => [
				'max-age' => 0,
			],
		];
	}

	public function getAbout() {

		$data["items"] = array();
		$service = Drupal::getContainer()->get('base_structure_service');
		$language = Drupal::languageManager()->getCurrentLanguage()->getId();

    	$data["banner"] = $service->getConfigURL("about_banner");
		$data["mission"] = $service->getConfigText("mission");
		$data["mission_img"] = $service->getConfigURL("mission_img");
		$data["vision"] = $service->getConfigText("vision");
		$data["vision_img"] = $service->getConfigURL("vision_img");
		$data["purpose"] = $service->getConfigText("purpose");
		$data["purpose_img"] = $service->getConfigURL("purpose_img");
		$data["banner_text"] = $service->getConfigText("about_text");

		$node_ids = Drupal::entityQuery('node')
            ->condition('type','values')
            ->condition('langcode',$language)
            ->condition('status', 1)
            ->accessCheck(FALSE)
            ->execute();

		if(!empty($node_ids)){
            $nodes = Node::loadMultiple($node_ids);
            foreach ($nodes as $node){
                $data['items'][] = $node->getTranslation($language);
            }
        }

		$library['library'][] = 'base_structure/about-styling';

		return [
			'#theme' => 'about_view',
			'#data' => $data,
			'#titulo' => $this->t('About View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];
	}

	public function getProductsServices() {

		$service = Drupal::getContainer()->get('base_structure_service');

        $data["banner"] = $service->getConfigURL("ps_banner");
		$data["text"] = $service->getConfigText("products_services_text");

		$library['library'][] = 'base_structure/products-services-styling';

		return [
			'#theme' => 'products_services_view',
			'#data' => $data,
			'#titulo' => $this->t('Products and Services View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];
	}

	public function getProducts() {

		$data["items"] = array();
		$service = Drupal::getContainer()->get('base_structure_service');
		$language = Drupal::languageManager()->getCurrentLanguage()->getId();

        $data["banner"] = $service->getConfigURL("ps_banner");
		$data["text"] = $service->getConfigText("products_services_text");

		$node_ids = Drupal::entityQuery('node')
            ->condition('type','products')
            ->condition('langcode',$language)
            ->condition('status', 1)
            ->accessCheck(FALSE)
    		->sort('nid', 'DESC')
			->addTag('pager')
			->pager(9)
            ->execute();

		if(!empty($node_ids)){
            $nodes = Node::loadMultiple($node_ids);
            foreach ($nodes as $node){
                $data['items'][] = $node->getTranslation($language);
            }
        }

		$library['library'][] = 'base_structure/products-services-styling';

		$build['content'] = [
			'#theme' => 'products_view',
			'#data' => $data,
			'#titulo' => $this->t('Products View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];

    $build['pager'] = array(
			'#type' => 'pager',
			'#weight' => 10,
		);

    return $build;
	}

	public function getServices() {

		$data["items"] = array();
		$service = Drupal::getContainer()->get('base_structure_service');
		$language = Drupal::languageManager()->getCurrentLanguage()->getId();

        $data["banner"] = $service->getConfigURL("ps_banner");
		$data["text"] = $service->getConfigText("products_services_text");

		$node_ids = Drupal::entityQuery('node')
            ->condition('type','services')
            ->condition('langcode',$language)
            ->condition('status', 1)
            ->accessCheck(FALSE)
			->addTag('pager')
			->pager(9)
            ->execute();

		if(!empty($node_ids)){
            $nodes = Node::loadMultiple($node_ids);
            foreach ($nodes as $node){
                $data['items'][] = $node->getTranslation($language);
            }
        }

		$library['library'][] = 'base_structure/products-services-styling';

		$build['content'] = [
			'#theme' => 'services_view',
			'#data' => $data,
			'#titulo' => $this->t('Services View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];

    $build['pager'] = array(
			'#type' => 'pager',
			'#weight' => 10,
		);

    return $build;
	}

	public function getNews($type = 'news') {

		$data["items"] = array();
		$data["boletin"] = array();
		$service = Drupal::getContainer()->get('base_structure_service');
		$language = Drupal::languageManager()->getCurrentLanguage()->getId();

    	$data["banner"] = $service->getConfigURL("news_banner");
		$data["text"] = $service->getConfigText("news_text");

		// Determinar qué tipo de contenido cargar
		if ($type == 'newsletter'|| $type=="newsletter") {

			// Solo cargar boletines
			$node_ids = $this->loadBoletines($language);
			if(!empty($node_ids)){
				$nodes = Node::loadMultiple($node_ids);
				foreach ($nodes as $node){
					$data['boletin'][] = $node->getTranslation($language);
				}
			}

		} else {

			// Solo cargar noticias (comportamiento por defecto)
			$node_ids = $this->loadNews($language);
			if(!empty($node_ids)){
				$nodes = Node::loadMultiple($node_ids);
				foreach ($nodes as $node){
					$data['items'][] = $node->getTranslation($language);
				}
			}
		}

		$library['library'][] = 'base_structure/news-styling';

		$data["type"] = $type;

		$build['content'] = array(
			'#theme' => 'news_view',
			'#data' => $data,
			'#titulo' => $this->t('News View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		);

		$build['pager'] = array(
			'#type' => 'pager',
			'#weight' => 10,
		);

		return $build;
	}

	private function loadNews($language) {
		return Drupal::entityQuery('node')
			->condition('type', 'news')
			->condition('langcode', $language)
			->condition('status', 1)
			->condition('field_date', date('Y-m-d-h-i-s'), '<=')
			->sort('field_date.value', 'DESC')
			->accessCheck(FALSE)
			->addTag('pager')
			->pager(9)
			->execute();
	}

	private function loadBoletines($language) {

		return Drupal::entityQuery('node')
			->condition('type', 'boletin')
			->condition('langcode', $language)
			->condition('status', 1)
			->sort('field_date.value', 'DESC')
			->accessCheck(FALSE)
			->addTag('pager')
			->pager(9)
			->execute();
	}

	public function getFaq() {

		$data["items"] = array();
		$service = Drupal::getContainer()->get('base_structure_service');
		$language = Drupal::languageManager()->getCurrentLanguage()->getId();

        $data["banner"] = $service->getConfigURL("faq_banner");
		$data["text"] = $service->getConfigText("faq_text");

		$node_ids = Drupal::entityQuery('node')
      ->condition('type','faq')
      ->condition('langcode',$language)
      ->condition('status', 1)
      ->accessCheck(FALSE)
			->addTag('pager')
			->pager(10)
            ->execute();

		if(!empty($node_ids)){
            $nodes = Node::loadMultiple($node_ids);
            foreach ($nodes as $node){
                $data['items'][] = $node->getTranslation($language);
            }
        }

		$library['library'][] = 'base_structure/faq-styling';

		$build['content'] = array(
			'#theme' => 'faq_view',
			'#data' => $data,
			'#titulo' => $this->t('FAQ View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		);

		$build['pager'] = array(
			'#type' => 'pager',
			'#weight' => 10,
		);

		return $build;
	}

	public function getContact() {

		$service = Drupal::getContainer()->get('base_structure_service');

    	$data["banner"] = $service->getConfigURL("contact_banner");
		$data["text"] = $service->getConfigText("contact_us_text");

		$data["address"] = $service->getConfigText("address");
    	$data["phone"] = $service->getConfigText("phone");
    	$data["email"] = $service->getConfigText("email");
		$data["addressMap"] = $service->getConfigText("addressMap");

    // Socials
    	$data["facebook"] = $service->getConfigText("facebook");
		$data["twitter"] = $service->getConfigText("twitter");
		$data["instagram"] = $service->getConfigText("instagram");
		$data["linkedin"] = $service->getConfigText("linkedin");
		$data["youtube"] = $service->getConfigText("youtube");
		$data["vimeo"] = $service->getConfigText("vimeo");
		$data["telegram"] = $service->getConfigText("telegram");
		$data["whatsapp"] = $service->getConfigText("whatsapp");
		
		$data["reference_one_img"] = $service->getConfigURL("reference_one_img");
        $data["reference_two_img"] = $service->getConfigURL("reference_two_img");

		$library['library'][] = 'base_structure/contact-map-styling';

		return [
			'#theme' => 'contact_view',
			'#data' => $data,
			'#titulo' => $this->t('Contact View'),
			'#attached' => $library,
			'#cache' => [
				'max-age' => 0,
			],
		];
	}

	public function getPage403(){

    $data['base_path'] = base_path();
		$library['library'][] = 'base_structure/error-styling';

        return [
            '#theme' => 'page_403_view',
            '#titulo' => 'Block Custom Title',
            '#descripcion' => 'Block Custom Description',
            '#data' => $data,
			'#attached'=> $library,
            '#cache' => [
                'max-age' => 0,
            ],
        ];
    }

	public function getPage404(){

    $data['base_path'] = base_path();
		$library['library'][] = 'base_structure/error-styling';

        return [
            '#theme' => 'page_404_view',
            '#titulo' => 'Block Custom Title',
            '#descripcion' => 'Block Custom Description',
            '#data' => $data,
			      '#attached'=> $library,
              '#cache' => [
                  'max-age' => 0,
              ],
        ];
    }

}
