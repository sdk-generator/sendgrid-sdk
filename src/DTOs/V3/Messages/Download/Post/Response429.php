<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RequestCsvResponse429Errors;

final class Response429 extends DTO
{
    public RequestCsvResponse429Errors $errors;
}
