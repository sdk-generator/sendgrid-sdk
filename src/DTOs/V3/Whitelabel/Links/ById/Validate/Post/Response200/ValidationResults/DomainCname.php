<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post\Response200\ValidationResults;

use \SDKRuntime\Attributes\{NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class DomainCname extends DTO
{
    #[Required, NullableField]
    public ?string $reason;

    #[Required]
    public bool $valid;
}
