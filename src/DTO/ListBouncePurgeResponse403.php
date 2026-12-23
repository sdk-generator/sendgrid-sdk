<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse403Errors;

final class ListBouncePurgeResponse403 extends DTO
{
    public ListBouncePurgeResponse403Errors $errors;
}
