<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Segments\N20;

use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class Get extends QueryParams
{
    public Strings $ids;

    public bool $no_parent_list_id;

    public string $parent_list_ids;
}
