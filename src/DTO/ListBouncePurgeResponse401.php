<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse401Errors;

final class ListBouncePurgeResponse401 extends DTO
{
    public ListBouncePurgeResponse401Errors $errors;
}
