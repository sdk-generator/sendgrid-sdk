<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPendingTeammateResponse200Result;

final class Response200 extends DTO
{
    public ListPendingTeammateResponse200Result $result;
}
