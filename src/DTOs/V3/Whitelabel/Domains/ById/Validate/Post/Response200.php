<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response200\ValidationResults;

final class Response200 extends DTO
{
    public int $id;

    public bool $valid;

    public ValidationResults $validation_results;
}
