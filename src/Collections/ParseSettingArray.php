<?php

declare(strict_types=1);

namespace SendGridSDK\Collections;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\ParseSetting> */
final class ParseSettingArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\ParseSetting::class;
}
