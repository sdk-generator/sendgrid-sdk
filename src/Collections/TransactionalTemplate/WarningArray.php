<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\TransactionalTemplate;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\TransactionalTemplate\Warning> */
final class WarningArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\TransactionalTemplate\Warning::class;
}
