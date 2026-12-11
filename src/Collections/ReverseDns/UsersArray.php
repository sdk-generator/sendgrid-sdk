<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\ReverseDns;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ReverseDns\UsersDTO> */
final class UsersArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ReverseDns\UsersDTO::class;
}
