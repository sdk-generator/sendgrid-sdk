<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBatchedContactResponse500Errors;

final class ListBatchedContactResponse500 extends DTO
{
    public ListBatchedContactResponse500Errors $errors;
}
