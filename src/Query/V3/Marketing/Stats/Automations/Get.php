<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Automations;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class Get extends QueryParams
{
    protected const array CSV = [
        'automation_ids',
    ];

    #[Length(min: 1, max: 25)]
    public Strings $automation_ids;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;
}
