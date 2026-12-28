<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Singlesends\Export;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class Get extends QueryParams
{
    protected const array CSV = [
        'ids',
    ];

    #[Length(min: 1, max: 50)]
    public Strings $ids;

    public string $timezone;
}
