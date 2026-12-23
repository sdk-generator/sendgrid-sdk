<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result;

final class Response200 extends DTO
{
    #[Required]
    public Result $result;
}
