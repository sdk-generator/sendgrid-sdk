<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\ListSingleSendTrackingStatQueryGroupBy;
use \SendGridSDK\Enums\AbPhaseId;

final class ListSingleSendTrackingStatQuery extends QueryParams
{
    protected const array CSV = [
        'group_by',
    ];

    public AbPhaseId $ab_phase_id;

    public string $ab_variation_id;

    public ListSingleSendTrackingStatQueryGroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;
}
