<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Count\Get;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Count\Get\Response200\BillableBreakdown;

final class Response200 extends DTO
{
    public BillableBreakdown $billable_breakdown;

    #[Range(min: 0)]
    public int $billable_count;

    #[Required]
    public int $contact_count;
}
