<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class OnBehalfOfHeaders2085cf27 extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
