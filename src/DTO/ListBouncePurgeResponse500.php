<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse500Errors;

final class ListBouncePurgeResponse500 extends DTO
{
    public ListBouncePurgeResponse500Errors $errors;
}
