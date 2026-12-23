<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"default":{"allOf":[{"enum":[false,true]}]}}}')]
final class UpdateBrandedLinkBody extends DTO
{
    public bool $default;
}
