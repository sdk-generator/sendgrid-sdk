<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListCampaignQuery extends QueryParams
{
    #[Range(min: 1)]
    public int $limit;

    #[Range(min: 0)]
    public int $offset;
}
