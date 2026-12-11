<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Post\SsoTeammates\Request;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\Post\SsoTeammates\Request\SubuserAccessDTO> */
final class SubuserAccessArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Post\SsoTeammates\Request\SubuserAccessDTO::class;
}
