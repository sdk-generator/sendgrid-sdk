<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\SinglesendsResponse;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\SinglesendsResponse\ResultsDTO> */
final class ResultsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\SinglesendsResponse\ResultsDTO::class;
}
