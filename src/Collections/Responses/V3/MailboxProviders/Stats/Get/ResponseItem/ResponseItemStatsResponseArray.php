<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\MailboxProviders\Stats\Get\ResponseItem;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\MailboxProviders\Stats\Get\ResponseItem\ResponseItemStatsResponse> */
final class ResponseItemStatsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\MailboxProviders\Stats\Get\ResponseItem\ResponseItemStatsResponse::class;
}
