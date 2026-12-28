<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Singlesends\ById\Links;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\V3\Marketing\Stats\Singlesends\ById\Links\Get\Query\GroupBy;
use \SendGridSDK\Enums\AbPhaseId;

final class Get extends QueryParams
{
    protected const array CSV = [
        'group_by',
    ];

    public AbPhaseId $ab_phase_id;

    public string $ab_variation_id;

    public GroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;
}
