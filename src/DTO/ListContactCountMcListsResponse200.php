<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListContactCountMcListsResponse200 extends DTO
{
    public int $billable_count;

    public int $contact_count;
}
