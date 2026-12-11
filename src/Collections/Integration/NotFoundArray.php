<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Integration;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Integration\NotFound> */
final class NotFoundArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Integration\NotFound::class;
}
