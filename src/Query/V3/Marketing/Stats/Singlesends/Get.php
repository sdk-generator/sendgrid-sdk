<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Singlesends;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class Get extends QueryParams
{
    protected const array CSV = [
        'singlesend_ids',
    ];

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    #[Length(min: 1, max: 25)]
    public Strings $singlesend_ids;
}
