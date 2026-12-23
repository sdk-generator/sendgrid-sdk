<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBatchedContactResponse200Result;

final class ListBatchedContactResponse200 extends DTO
{
    public ListBatchedContactResponse200Result $result;
}
