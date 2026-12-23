<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListRecipientsFromContactDbListQuery extends QueryParams
{
    public int $page;

    public int $page_size;
}
