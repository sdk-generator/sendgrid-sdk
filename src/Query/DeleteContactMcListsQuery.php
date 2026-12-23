<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class DeleteContactMcListsQuery extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $contact_ids;
}
