<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPendingTeammateResponse200Result;

final class ListPendingTeammateResponse200 extends DTO
{
    public ListPendingTeammateResponse200Result $result;
}
