<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RequestCsvResponse400Errors;

final class Response400 extends DTO
{
    public RequestCsvResponse400Errors $errors;
}
