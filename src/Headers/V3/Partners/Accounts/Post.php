<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Partners\Accounts;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('T-Test-Account')]
    public string $TTestAccount;
}
