<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse404Errors;

final class ListBouncePurgeResponse404 extends DTO
{
    public ListBouncePurgeResponse404Errors $errors;
}
