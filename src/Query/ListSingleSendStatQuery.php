<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\{Items, Range};
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class ListSingleSendStatQuery extends QueryParams
{
    protected const array CSV = [
        'singlesend_ids',
    ];

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    #[Items(min: 1, max: 25)]
    public Strings $singlesend_ids;
}
