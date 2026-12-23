<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DeleteContactDbListQuery extends QueryParams
{
    public bool $delete_contacts;
}
