<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class IdsTimezoneQuery extends QueryParams
{
    protected const array CSV = [
        'ids',
    ];

    #[Items(min: 1, max: 50)]
    public Strings $ids;

    public string $timezone;
}
