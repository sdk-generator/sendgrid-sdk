<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMessageResponse429Errors;

final class Response429 extends DTO
{
    public ListMessageResponse429Errors $errors;
}
