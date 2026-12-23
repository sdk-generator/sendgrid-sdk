<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSearchRecipientResponse200Recipients;

final class ListSearchRecipientResponse200 extends DTO
{
    public ListSearchRecipientResponse200Recipients $recipients;
}
