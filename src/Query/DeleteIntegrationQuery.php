<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;

final class DeleteIntegrationQuery extends QueryParams
{
    #[Required]
    public Strings $ids;
}
