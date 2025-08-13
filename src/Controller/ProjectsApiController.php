<?php

namespace Drupal\projects\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProjectsApiController extends ControllerBase {

  public function getProjects() {
    $query = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->getQuery()
      ->condition('type', 'project')
      ->sort('created', 'DESC')
      ->execute();

    $nodes = Node::loadMultiple($query);

    $data = [];
    foreach ($nodes as $node) {
      $data[] = [
        'title' => $node->label(),
        'description' => $node->get('field_description')->value,
        'image' => $node->get('field_image')->entity ?
          file_create_url($node->get('field_image')->entity->getFileUri()) : null,
        'end_date' => $node->get('field_end_date')->value,
      ];
    }

    return new JsonResponse($data);
  }
}
