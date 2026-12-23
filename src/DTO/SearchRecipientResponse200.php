<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchRecipientResponse200Recipients;

final class SearchRecipientResponse200 extends DTO
{
    public int $recipient_count;

    public SearchRecipientResponse200Recipients $recipients;
}
