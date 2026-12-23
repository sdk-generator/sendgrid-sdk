<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ListContactCountResponse200 extends DTO
{
    public ListContactCountResponse200BillableBreakdown $billable_breakdown;

    #[Range(min: 0)]
    public int $billable_count;

    #[Required]
    public int $contact_count;
}
