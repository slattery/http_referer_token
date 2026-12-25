<?php

declare(strict_types=1);

namespace Drupal\http_referer_token\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for http_referer_token.
 */
class HttpRefererTokenHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.http_referer_token') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'http_referer_token.using_tokens']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The HTTP Referer Token module provides tokens for the address of the page a visitor came from, and for its parts. See <a href=":topic">Using HTTP Referer tokens</a> for the list of tokens.', [':topic' => $topic->toString()]) . '</p>';
  }

}
