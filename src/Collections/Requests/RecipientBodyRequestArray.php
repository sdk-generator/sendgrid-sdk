<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Requests;

/** @extends \TypedArray\TypedArray<\SendGridSDK\Requests\RecipientBodyRequest> */
final class RecipientBodyRequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\Requests\RecipientBodyRequest::class;
}
