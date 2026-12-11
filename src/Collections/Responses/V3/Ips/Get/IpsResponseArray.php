<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Responses\V3\Ips\Get;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Responses\V3\Ips\Get\IpsResponse> */
final class IpsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Responses\V3\Ips\Get\IpsResponse::class;
}
