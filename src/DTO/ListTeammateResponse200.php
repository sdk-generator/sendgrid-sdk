<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTeammateResponse200Result;

final class ListTeammateResponse200 extends DTO
{
    public ListTeammateResponse200Result $result;
}
