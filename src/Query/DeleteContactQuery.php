<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DeleteContactQuery extends QueryParams
{
    public string $delete_all_contacts;

    public string $ids;
}
