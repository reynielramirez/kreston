<?php

namespace Drupal\base_structure\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;
use Drupal;

/**
 * @Block(
 *   id = "default_block",
 *   admin_label = @Translation("Bloque Default")
 * )
 */

class DefaultBlock extends BlockBase {

	public function build() {

		return [
			'#markup' => $this->t('Default Block'),
		];
	}
}
