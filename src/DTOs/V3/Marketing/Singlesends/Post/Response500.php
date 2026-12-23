<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public CreateSingleSendResponse500Errors $errors;
}
