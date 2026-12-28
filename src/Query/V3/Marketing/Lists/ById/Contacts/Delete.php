<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Lists\ById\Contacts;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $contact_ids;
}
