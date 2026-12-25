<?php

declare(strict_types=1);

namespace Drupal\Tests\http_referer_token\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests the module's help page and help topic.
 */
#[Group('http_referer_token')]
#[RunTestsInSeparateProcesses]
class HttpRefererTokenHelpTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'help', 'token', 'http_referer_token'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installConfig(['system', 'user']);
    $this->setUpCurrentUser([], ['access help pages']);
  }

  /**
   * Requests a page and returns its HTML.
   */
  protected function getPage(string $path): string {
    $response = $this->container->get('http_kernel')->handle(Request::create($path));
    $this->assertSame(200, $response->getStatusCode());
    return (string) $response->getContent();
  }

  /**
   * Tests that the help page links to the help topic.
   */
  public function testHelpPage(): void {
    $this->assertStringContainsString(
      'href="/admin/help/topic/http_referer_token.using_tokens"',
      $this->getPage('/admin/help/http_referer_token'),
    );
  }

  /**
   * Tests that the help topic documents every token.
   */
  public function testHelpTopic(): void {
    $html = $this->getPage('/admin/help/topic/http_referer_token.using_tokens');
    $this->assertStringContainsString('Using HTTP Referer tokens', $html);
    foreach (array_keys(http_referer_token_token_info()['tokens']['http_referer']) as $token) {
      $this->assertStringContainsString("[http_referer:$token", $html);
    }
  }

}
