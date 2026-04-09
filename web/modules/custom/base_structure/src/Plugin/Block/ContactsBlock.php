<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\base_structure\Service\BaseStructureService;
use Drupal;
use Drupal\file\Entity\File;
use Drupal\block\Entity\Block;

/**
 * @Block(
 * 	 id = "contacts_block",
 * 	 admin_label = @Translation("Bloque para los datos de contacto")
 * )
 */

class ContactsBlock extends BlockBase implements ContainerFactoryPluginInterface {

    /**
     * The form builder.
     *
     * @var \Drupal\Core\Form\FormBuilderInterface
     */
    protected $formBuilder;

    /**
     * Constructs a new SubscribeBlock.
     *
     * @param array $configuration
     *   A configuration array containing information about the plugin instance.
     * @param string $plugin_id
     *   The plugin_id for the plugin instance.
     * @param mixed $plugin_definition
     *   The plugin implementation definition.
     * @param \Drupal\Core\Form\FormBuilderInterface $form_builder
     *   The form builder.
     */
    public function __construct(array $configuration, $plugin_id, $plugin_definition, FormBuilderInterface $form_builder) {
        parent::__construct($configuration, $plugin_id, $plugin_definition);
        $this->formBuilder = $form_builder;
    }

    /**
     * {@inheritdoc}
     */
    public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
        return new static(
        $configuration,
        $plugin_id,
        $plugin_definition,
        $container->get('form_builder')
        );
    }

    public function build(){

    $data['links'] = [];
	$service = Drupal::getContainer()->get('base_structure_service');
    $language = Drupal::languageManager()->getCurrentLanguage()->getId();

	$data["address"] = $service->getConfigText("address");
    $data["phone"] = $service->getConfigText("phone");
    $data["email"] = $service->getConfigText("email");

    // Socials
    $data["facebook"] = $service->getConfigText("facebook");
    $data["twitter"] = $service->getConfigText("twitter");
    $data["instagram"] = $service->getConfigText("instagram");
    $data["linkedin"] = $service->getConfigText("linkedin");
    $data["youtube"] = $service->getConfigText("youtube");
    $data["vimeo"] = $service->getConfigText("vimeo");
    $data["telegram"] = $service->getConfigText("telegram");
    $data["whatsapp"] = $service->getConfigText("whatsapp");

    //$blockContactenos = Block::load('kreston_contactenos');
    //$blockSuscribete = Block::load('kreston_suscribete');

    $data["feedback_form"] = $this->formBuilder->getForm('\Drupal\base_structure\Plugin\Form\FeedbackForm');
    $data["subscribe_form"] = $this->formBuilder->getForm('\Drupal\base_structure\Plugin\Form\SubscribeForm');
    
    $nodeLinksIds = Drupal::entityQuery('node')
            ->condition('type','links')
            ->condition('langcode',$language)
            ->condition('status', 1)
            ->accessCheck(FALSE)
            ->execute();

    if(!empty($nodeLinksIds)){
        $nodes = Node::loadMultiple($nodeLinksIds);
        foreach ($nodes as $node){
            $data['links'][] = $node->getTranslation($language);
        }
    }

    $library['library'][] = 'base_structure/contacts-styling';

    return [
        '#theme' => 'contacts_block',
        '#titulo' => $this->t('Contacts Block'),
        '#data' => $data,
        '#attached' => $library,
        '#cache' => [
            'max-age' => 0,
        ],
    ];
    }
}
