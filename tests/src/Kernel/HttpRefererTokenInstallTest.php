<?php

declare(strict_types=1);

namespace Drupal\Tests\http_referer_token\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('http_referer_token')]
#[RunTestsInSeparateProcesses]
class HttpRefererTokenInstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that the module installs with its dependency and uninstalls cleanly.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['http_referer_token']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('http_referer_token'));
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('token'));

    \Drupal::service('module_installer')->uninstall(['http_referer_token']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('http_referer_token'));
  }

}
