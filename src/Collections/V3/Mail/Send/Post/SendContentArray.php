<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Mail\Send\Post;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\V3\Mail\Send\Post\SendContentDTO> */
final class SendContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\V3\Mail\Send\Post\SendContentDTO::class;
}
