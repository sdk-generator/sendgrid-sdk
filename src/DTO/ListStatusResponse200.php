<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListStatusResponse200Status;

final class ListStatusResponse200 extends DTO
{
    public ListStatusResponse200Status $status;
}
