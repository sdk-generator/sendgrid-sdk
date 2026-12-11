<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\AccountProvisioning;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\AccountProvisioning\Account> */
final class AccountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\AccountProvisioning\Account::class;
}
