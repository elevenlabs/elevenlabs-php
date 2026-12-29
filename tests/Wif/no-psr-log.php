<?php

// Builds clients and sends requests while any attempt to load a psr/log class is fatal: psr/log isn't a dependency.
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

spl_autoload_register(static function (string $class): void {
  if (str_starts_with($class, 'Psr\\Log\\')) {
    throw new \Error('psr/log class loaded: ' . $class);
  }
}, true, true);

use ElevenLabs\ElevenLabs;
use ElevenLabs\Tests\Wif\FakeApi;
use ElevenLabs\Wif\TokenSources;
use ElevenLabs\Wif\WorkloadIdentityCredentials;

$api = new FakeApi();
(new ElevenLabs('my-key', ['baseUrl' => 'https://api.example.test', 'client' => $api]))->models->list();
$source = $_SERVER['argv'][1];
$credentials = new WorkloadIdentityCredentials(
  'urn:elevenlabs-xi:workload_identity_federation:pool_1',
  'urn:elevenlabs-xi:api_key:key_1',
  TokenSources::file($source)
);
(new ElevenLabs(null, ['baseUrl' => 'https://api.example.test', 'client' => $api, 'workloadIdentity' => $credentials]))->models->list();
echo count($api->exchanges()), ' ', count($api->apiCalls()), "\n";
