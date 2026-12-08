<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * User-defined policy name
     */
    public string $name;
    public \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post\PoliciesOauthDTO $oauth;
    public \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post\PoliciesSignatureDTO $signature;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
