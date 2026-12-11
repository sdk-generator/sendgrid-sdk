<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\AutomationsResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\AutomationsResponse\ResultsDTO> */
final class ResultsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\AutomationsResponse\ResultsDTO::class;
}
