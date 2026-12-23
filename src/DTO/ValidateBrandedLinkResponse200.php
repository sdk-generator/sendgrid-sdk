<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class ValidateBrandedLinkResponse200 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public bool $valid;

    #[Required]
    public ValidateBrandedLinkResponse200ValidationResults $validation_results;
}
