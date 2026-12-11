<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Sso;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Sso\CertificateBody> */
final class CertificateBodyArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Sso\CertificateBody::class;
}
