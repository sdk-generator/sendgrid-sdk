<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\{ListClickTrackingStatQueryGroupBy, Strings};

final class ListClickTrackingStatQuery extends QueryParams
{
    protected const array CSV = [
        'group_by',
        'step_ids',
    ];

    public ListClickTrackingStatQueryGroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    public Strings $step_ids;
}
