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
 * 	 id = "contact_map_block",
 * 	 admin_label = @Translation("Bloque para los datos de contacto")
 * )
 */

class ContactMapBlock extends BlockBase {

    public function build(){

		$service = Drupal::getContainer()->get('base_structure_service');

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

        $blockContactenos = Block::load('kreston_contactenos');
        $blockSuscribete = Block::load('kreston_suscribete');

		if (!$blockContactenos) {
		  return ['#markup' => $this->t('Bloque no encontrado')];
		}

        if (!$blockSuscribete) {
		  return ['#markup' => $this->t('Bloque no encontrado')];
		}

		// Renderizar el bloque
		$data["form_contactenos"] = \Drupal::entityTypeManager()
		->getViewBuilder('block')
		->view($blockContactenos);

		$data["form_suscribete"] = \Drupal::entityTypeManager()
		->getViewBuilder('block')
		->view($blockSuscribete);

		$library['library'][] = 'base_structure/contact-map-styling';

		return [
            '#theme' => 'contact_map_block',
            '#titulo' => $this->t('Contact Map Block'),
            '#data' => $data,
			      '#attached' => $library,
            '#cache' => [
                'max-age' => 0,
            ],
        ];
    }
}
