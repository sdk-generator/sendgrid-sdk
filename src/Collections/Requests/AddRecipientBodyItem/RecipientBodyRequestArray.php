<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Requests\AddRecipientBodyItem;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Requests\AddRecipientBodyItem\RecipientBodyRequest> */
final class RecipientBodyRequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Requests\AddRecipientBodyItem\RecipientBodyRequest::class;
}
