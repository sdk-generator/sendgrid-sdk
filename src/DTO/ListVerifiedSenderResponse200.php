<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderResponse200Results;

final class ListVerifiedSenderResponse200 extends DTO
{
    public ListVerifiedSenderResponse200Results $results;
}
