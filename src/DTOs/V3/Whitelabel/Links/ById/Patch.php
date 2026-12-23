<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById;

use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"default":{"allOf":[{"enum":[false,true]}]}}}')]
final class Patch extends DTO
{
    public bool $default;
}
