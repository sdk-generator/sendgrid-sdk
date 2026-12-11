<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Mc\ContactsError\Response;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Mc\ContactsError\Response\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mc\ContactsError\Response\ErrorsDTO::class;
}
