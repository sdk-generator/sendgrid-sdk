<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Seq;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Seq\Score> */
final class ScoreArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Seq\Score::class;
}
