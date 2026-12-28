<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;
use \SendGridSDK\Api\V3\ApiKeysApi;

$key = getenv('SENDGRID_API_KEY') ?: throw new RuntimeException('Set SENDGRID_API_KEY.');
$connector = new Connector(
    ApiKeysApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['BearerAuth' => new Bearer($key)]),
);

$page = ApiKeysApi::get(connector: $connector);
echo count($page->result), " keys on this page\n";
