<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRecipientsFromContactDbListResponse200Recipients;

final class ListRecipientsFromContactDbListResponse200 extends DTO
{
    public ListRecipientsFromContactDbListResponse200Recipients $recipients;
}
