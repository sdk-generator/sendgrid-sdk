<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListSubuserByTemplateQuery extends QueryParams
{
    public int $after_subuser_id;

    public int $limit;

    public string $username;
}
