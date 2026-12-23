<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSenderMcSendersResponse200Results;

final class ListSenderMcSendersResponse200 extends DTO
{
    public ListSenderMcSendersResponse200Results $results;
}
