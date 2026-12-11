<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\User\Webhooks\Security\Policies\Get\PoliciesItem;

final class PoliciesItemOauthResponse extends \SDKGenerator\Runtime\DTO
{
    public string $client_id;
    public \TypedArray\StringArray $scopes;
    public string $token_url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'client_id' => is_string($value) ? $this->client_id = $value : parent::assignMember($name, $value),
            'scopes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->scopes = $list : parent::assignMember($name, $value),
            'token_url' => is_string($value) ? $this->token_url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
