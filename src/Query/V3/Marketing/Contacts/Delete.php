<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Contacts;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $delete_all_contacts;

    public string $ids;
}
