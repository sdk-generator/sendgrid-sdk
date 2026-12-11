<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ScheduledSendStatus> */
final class ScheduledSendStatusArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ScheduledSendStatus::class;
}
