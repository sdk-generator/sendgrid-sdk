<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\{Items, Range};
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class ListAutomationStatQuery extends QueryParams
{
    protected const array CSV = [
        'automation_ids',
    ];

    #[Items(min: 1, max: 25)]
    public Strings $automation_ids;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;
}
