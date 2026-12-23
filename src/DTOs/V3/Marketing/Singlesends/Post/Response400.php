<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSingleSendResponse400Errors;

final class Response400 extends DTO
{
    public CreateSingleSendResponse400Errors $errors;
}
