<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSenderResponse200Result;

final class ListSenderResponse200 extends DTO
{
    public ListSenderResponse200Result $result;
}
