<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\LmcCampaignsErrorResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\LmcCampaignsErrorResponse\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\LmcCampaignsErrorResponse\ErrorsDTO::class;
}
