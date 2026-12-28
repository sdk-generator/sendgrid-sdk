<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Integrations;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class Delete extends QueryParams
{
    #[Required]
    public Strings $ids;
}
