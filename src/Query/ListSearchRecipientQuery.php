<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class ListSearchRecipientQuery extends QueryParams
{
    #[Wire('{field_name}')]
    public string $Field_name;
}
