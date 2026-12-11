<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Partners\Accounts;

final class Post extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('T-Test-Account')]
    public ?string $TTestAccount;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $TTestAccount = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($TTestAccount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->TTestAccount = $TTestAccount;
        }
        $this->validateLevel('request');
    }
}
