<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Email;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Email\OneOfLogsEvent> */
final class OneOfLogsEventArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Email\OneOfLogsEvent::class;
}
