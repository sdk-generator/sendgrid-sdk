<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Mail\Send\Post;

/** @extends \SDKGenerator\Runtime\TypedArray<\SendGridSDK\DTOs\V3\Mail\Send\Post\SendPersonalizationsDTO> */
final class SendPersonalizationsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\V3\Mail\Send\Post\SendPersonalizationsDTO::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => false,
    ];
}
