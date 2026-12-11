<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Singlesend\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Singlesend\Response\WarningsDTO> */
final class WarningsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Singlesend\Response\WarningsDTO::class;
}
