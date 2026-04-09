<?php

namespace Drupal\base_structure\Service;

use Drupal\Core\Entity\Query\QueryInterface;
use Drupal\file\Entity\File;

class BaseStructureService {
    protected $config;

    public function __construct() {
        $language = \Drupal::languageManager()->getCurrentLanguage()->getId();
        $config_name = 'general_contents_'.$language.'.settings';
        $this->config = \Drupal::configFactory()->getEditable($config_name);
    }

    public function getConfigText($id) {
        return $this->config->get($id);
    }

    public function getConfigFile($id) {

        $value = $this->getConfigText($id);
        return ($value)? File::load($value) : null;
    }

    public function getConfigURL($id) {
        $file = $this->getConfigFile($id);
        return ($file)? $file->getFileUri() : null;
    }

    public function Test() {

        $language = \Drupal::languageManager()->getCurrentLanguage()->getId();
        $config_name = 'general_contents_'.$language.'.settings';
        return \Drupal::configFactory()->getEditable($config_name);

    }

    public function addGroup(&$form, $id, $title) {

        $form[$id] = [
            '#type' => 'details',
            '#title' => t($title),
            '#open' => FALSE,
        ];

    }

    public function addTextfield(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'textfield',
            '#title' => t($title),
            '#default_value' => $this->config->get($id),
            '#maxlength' => 50,
            '#description' => t('Admite hasta 50 caracteres.'),
        ];

    }

    public function addTextarea(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'textarea',
            '#title' => t($title),
            '#rows' => 5,
            '#resizable' => 'vertical',
            '#default_value' => $this->config->get($id),
        ];

    }

    public function addAddress(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'textfield',
            '#title' => t($title),
            '#default_value' => $this->config->get($id),
            '#maxlength' => 200,
            '#description' => t('Admite hasta 200 caracteres.'),
        ];

    }

    public function addNumber(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'textfield',
            '#title' => t($title),
            '#description' => 'número',
            '#default_value' => $this->config->get($id),
            '#maxlength' => 6,
            '#size' => 3,
        ];

    }

    public function addPhone(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'tel',
            '#title' => t($title),
            '#default_value' => $this->config->get($id),
            '#maxlength' => 200,
            '#description' => t('Admite hasta 200 caracteres.'),
        ];

    }

    public function addEmail(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'email',
            '#title' => t($title),
            '#default_value' => $this->config->get($id),
            '#description' => t('Debe tener el formato usuario@dominio.'),
        ];

    }

    public function addLink(&$form, $group, $id, $title) {

        $form[$group][$id] = [
            '#type' => 'textfield',
            '#title' => t($title),
            '#description' => t('Link'),
            '#default_value' => $this->config->get($id),
            '#maxlength' => 255,
            '#size' => 64,
        ];

    }

    public function addImage(&$form, $group, $id, $title) {

        $default_value = $this->config->get($id);
        $form[$group][$id] = [
            '#type' => 'managed_file',
            '#title' => t($title),
            '#upload_location' => 'public://static/images',
            '#upload_validators' => [
                'FileExtension' => [
                    'extensions' => 'jpg jpeg png gif svg',
                ]
            ],
            '#default_value' => $default_value ? array($default_value) : array(),
            '#description' => t('Allowed types:').' jpg, jpeg, png, gif, svg',
        ];

    }

    public function addImages(&$form, $group, $id, $title) {

        $default_value = $this->config->get($id);
        $form[$group][$id] = [
            '#type' => 'managed_file',
            '#title' => t($title),
            '#upload_location' => 'public://static/images',
            '#upload_validators' => [
                'FileExtension' => [
                    'extensions' => 'jpg jpeg png gif svg',
                ]
            ],
            '#multiple' => TRUE,
            '#default_value' => $default_value ? $default_value : array(),
            '#description' => t('Allowed types:').' jpg, jpeg, png, gif, svg',
        ];

    }

    public function addFile(&$form, $group, $id, $title) {

        $default_value = $this->config->get($id);
        $form[$group][$id] = [
            '#type' => 'managed_file',
            '#title' => t($title),
            '#upload_location' => 'public://static/files',
            '#upload_validators' => [
                'FileExtension' => [
                    'extensions' => 'rar zip pdf doc docx ppt pptx xls xlsx',
                ],
            ],
            '#default_value' => $default_value ? array($default_value) : array(),
            '#description' => t('Allowed types:').' pdf, rar, zip',
        ];

    }

    public function addFiles(&$form, $group, $id, $title) {

        $default_value = $this->config->get($id);
        $form[$group][$id] = [
            '#type' => 'managed_file',
            '#title' => t($title),
            '#upload_location' => 'public://static/files',
            '#upload_validators' => [
                'FileExtension' => [
                    'extensions' => 'rar zip pdf doc docx ppt pptx xls xlsx',
                ],
            ],
            '#multiple' => TRUE,
            '#default_value' => $default_value ? $default_value : array(),
            '#description' => t('Allowed types:').' pdf, rar, zip',
        ];

    }

    public function addFormattedTextarea(&$form, $group, $id, $title) {
        $default_value = $this->config->get($id);
        if (!is_array($default_value)) {
            $default_value = [
                'value' => $default_value,
                'format' => 'basic_html', // Cambia esto si tu formato por defecto es otro
            ];
        }
        $form[$group][$id] = [
            '#type' => 'text_format',
            '#title' => t($title),
            '#format' => $default_value['format'],
            '#default_value' => $default_value['value'],
            '#rows' => 8,
            '#description' => t('Puedes usar formato HTML básico.'),
        ];
    }

    public function saveText($id, array &$data) {
        $this->config->set($id, $data[$id]);
    }

    public function saveImage($id, array &$data) {

        if (!empty($data[$id]) && !empty($data[$id][0])) {
            $image = $data[$id][0];
            $file = File::load($image);
            if ($file) {
                $file->setPermanent();
                $file->save();
            }
            $this->config->set($id, $image);
        } else {
            $this->config->set($id, null);
        }

    }

    public function saveImages($id, array &$data) {

        if (!empty($data[$id])) {
            foreach($data[$id] as $image) {
                $file = File::load($image);
                if ($file) {
                    $file->setPermanent();
                    $file->save();
                }
            }
            $this->config->set($id, $data[$id]);
        } else {
            $this->config->set($id, array());
        }

    }

    public function saveFile($id, array &$data) {

        if (!empty($data[$id]) && !empty($data[$id][0])) {
            $value = $data[$id][0];
            $file = File::load($value);
            if ($file) {
                $file->setPermanent();
                $file->save();
            }
            $this->config->set($id, $value);
        } else {
            $this->config->set($id, null);
        }

    }

    public function saveFiles($id, array &$data) {

        if (!empty($data[$id])) {
            foreach($data[$id] as $item) {
                $file = File::load($item);
                if ($file) {
                    $file->setPermanent();
                    $file->save();
                }
            }
            $this->config->set($id, $data[$id]);
        } else {
            $this->config->set($id, array());
        }

    }

    public function saveFormattedTextarea($id, array &$data) {
        $this->config->set($id, $data[$id]);
    }

    public function saveConfig(){
        $this->config->save();
    }

}
