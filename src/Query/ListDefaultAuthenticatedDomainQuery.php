<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListDefaultAuthenticatedDomainQuery extends QueryParams
{
    public string $domain;
}
