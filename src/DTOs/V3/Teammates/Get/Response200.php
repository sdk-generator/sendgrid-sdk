<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTeammateResponse200Result;

final class Response200 extends DTO
{
    public ListTeammateResponse200Result $result;
}
