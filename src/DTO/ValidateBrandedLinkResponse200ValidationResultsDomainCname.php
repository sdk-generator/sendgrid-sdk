<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class ValidateBrandedLinkResponse200ValidationResultsDomainCname extends DTO
{
    #[Required, NullableField]
    public ?string $reason;

    #[Required]
    public bool $valid;
}
