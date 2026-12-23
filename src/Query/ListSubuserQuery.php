<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\SubusersRegion;

final class ListSubuserQuery extends QueryParams
{
    public bool $include_region;

    public int $limit;

    #[Range(min: 0)]
    public int $offset;

    public SubusersRegion $region;

    public string $username;
}
