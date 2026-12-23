<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post\Response200\ValidationResults;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class Response200 extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public bool $valid;

    #[Required]
    public ValidationResults $validation_results;
}
