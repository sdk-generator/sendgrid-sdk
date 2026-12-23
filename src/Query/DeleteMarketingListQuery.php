<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DeleteMarketingListQuery extends QueryParams
{
    public bool $delete_contacts;
}
