<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\MailboxProviders\Stats;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\AggregatedBy3;

final class Get extends QueryParams
{
    public AggregatedBy3 $aggregated_by;

    public string $end_date;

    public string $mailbox_providers;

    #[Required]
    public string $start_date;
}
