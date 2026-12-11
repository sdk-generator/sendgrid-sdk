<?php

declare(strict_types=1);

namespace SendGridSDK\PathParams\V3\Asm\Groups\ByGroupId\Suppressions;

final class ByEmail extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'email',
        'group_id',
    ];

    public string $email;
    public string $group_id;

    public function __construct(string $email, string $group_id)
    {
        $this->email = $email;
        $this->group_id = $group_id;
        $this->validateLevel('request');
    }
}
