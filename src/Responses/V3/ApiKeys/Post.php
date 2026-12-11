<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\ApiKeys;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public string $api_key;
    public string $api_key_id;
    public string $name;
    public \TypedArray\StringArray $scopes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'api_key' => is_string($value) ? $this->api_key = $value : parent::assignMember($name, $value),
            'api_key_id' => is_string($value) ? $this->api_key_id = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scopes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->scopes = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
