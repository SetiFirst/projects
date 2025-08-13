<?php

namespace Drupal\projects\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;

/**
 * @Block(
 *   id = "latest_projects_block",
 *   admin_label = @Translation("Последние проекты")
 * )
 */
class LatestProjectsBlock extends BlockBase {

  public function build() {
    $query = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->getQuery()
      ->condition('type', 'project')
      ->sort('created', 'DESC')
      ->range(0, 3)
      ->execute();

    $nodes = Node::loadMultiple($query);

    $items = [];
    foreach ($nodes as $node) {
      $items[] = [
        '#type' => 'link',
        '#title' => $node->label(),
        '#url' => $node->toUrl(),
      ];
    }

    return [
      '#theme' => 'item_list',
      '#items' => $items,
      '#title' => $this->t('Последние проекты'),
    ];
  }
}
