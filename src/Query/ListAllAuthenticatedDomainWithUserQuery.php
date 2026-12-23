<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListAllAuthenticatedDomainWithUserQuery extends QueryParams
{
    #[Required]
    public string $username;
}
