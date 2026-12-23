<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DuplicateSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public DuplicateSingleSendResponse500Errors $errors;
}
