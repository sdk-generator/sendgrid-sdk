<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMessageResponse200Messages;

final class ListMessageResponse200 extends DTO
{
    public ListMessageResponse200Messages $messages;
}
