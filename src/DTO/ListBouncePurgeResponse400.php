<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse400Errors;

final class ListBouncePurgeResponse400 extends DTO
{
    public ListBouncePurgeResponse400Errors $errors;
}
