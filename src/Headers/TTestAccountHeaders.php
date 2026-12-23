<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class TTestAccountHeaders extends Headers
{
    #[Wire('T-Test-Account')]
    public string $TTestAccount;
}
