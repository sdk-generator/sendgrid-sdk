<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Messages\Download;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public string $query;
}
