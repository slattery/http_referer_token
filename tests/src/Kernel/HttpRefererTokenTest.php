<?php

declare(strict_types=1);

namespace Drupal\Tests\http_referer_token\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests the tokens built from the HTTP Referer header.
 */
#[Group('http_referer_token')]
#[RunTestsInSeparateProcesses]
class HttpRefererTokenTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'token', 'http_referer_token'];

  /**
   * Replaces tokens during a request that has the given referer.
   *
   * @param string $text
   *   The text containing tokens.
   * @param string|null $referer
   *   The Referer header, or NULL to send none.
   *
   * @return string
   *   The text with tokens replaced.
   */
  protected function replaceWithReferer(string $text, ?string $referer): string {
    $server = $referer === NULL ? [] : ['HTTP_REFERER' => $referer];
    $request_stack = $this->container->get('request_stack');
    $request_stack->push(Request::create('/', 'GET', [], [], [], $server));
    try {
      return $this->container->get('token')->replace($text);
    }
    finally {
      $request_stack->pop();
    }
  }

  /**
   * Tests that every token is listed for site builders.
   */
  public function testTokenInfo(): void {
    // Core's own date tokens need the default date formats.
    $this->installConfig(['system']);
    $info = $this->container->get('token')->getInfo();

    $this->assertArrayHasKey('http_referer', $info['types']);
    $this->assertEqualsCanonicalizing(
      ['ext', 'raw', 'path', 'query', 'fragment'],
      array_keys($info['tokens']['http_referer']),
    );
    $this->assertTrue($info['tokens']['http_referer']['query']['dynamic']);
  }

  /**
   * Tests token replacement.
   */
  #[DataProvider('providerReplacement')]
  public function testReplacement(string $token, ?string $referer, string $expected): void {
    $this->assertSame($expected, $this->replaceWithReferer($token, $referer));
  }

  /**
   * Provides a token, a referer and the expected replacement.
   *
   * A token without a value is left in the text unreplaced.
   */
  public static function providerReplacement(): array {
    $external = 'https://example.com/a/b?color=red&size=0';
    return [
      'raw, external' => ['[http_referer:raw]', 'https://example.com/a/b', 'https://example.com/a/b'],
      'raw, relative' => ['[http_referer:raw]', '/a/b?color=red', '/a/b?color=red'],
      'raw is escaped' => ['[http_referer:raw]', $external, 'https://example.com/a/b?color=red&amp;size=0'],
      'path, external' => ['[http_referer:path]', $external, 'https://example.com/a/b'],
      'path, relative' => ['[http_referer:path]', '/a/b?color=red', '/a/b'],
      'ext, external' => ['[http_referer:ext]', $external, '1'],
      'ext, relative' => ['[http_referer:ext]', '/a/b', '[http_referer:ext]'],
      // Browsers send absolute URLs, so the site's own pages count as external.
      'ext, own host' => ['[http_referer:ext]', 'http://localhost/a/b', '1'],
      'query, present' => ['[http_referer:query:color]', $external, 'red'],
      'query, zero' => ['[http_referer:query:size]', $external, '[http_referer:query:size]'],
      'query, none in referer' => ['[http_referer:query:color]', 'https://example.com/a', '[http_referer:query:color]'],
      'query, other key in referer' => ['[http_referer:query:shape]', $external, '[http_referer:query:shape]'],
      'query, array value' => [
        '[http_referer:query:color]',
        'https://example.com/a?color[]=red',
        '[http_referer:query:color]',
      ],
      'fragment, present' => ['[http_referer:fragment]', 'https://example.com/a#top', 'top'],
      'fragment, none in referer' => ['[http_referer:fragment]', $external, '[http_referer:fragment]'],
      'raw, no referer' => ['[http_referer:raw]', NULL, '[http_referer:raw]'],
      'path, no referer' => ['[http_referer:path]', NULL, '[http_referer:path]'],
      'query, no referer' => ['[http_referer:query:color]', NULL, '[http_referer:query:color]'],
    ];
  }

}
