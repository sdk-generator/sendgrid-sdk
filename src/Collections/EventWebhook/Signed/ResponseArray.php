<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\EventWebhook\Signed;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\EventWebhook\Signed\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\EventWebhook\Signed\Response::class;
}
