<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Whitelabel\Domains\DefaultResource\Get;

final class DomainsDefaultResourceResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'automatic_security',
        'custom_spf',
        'default',
        'dns',
        'domain',
        'id',
        'ips',
        'legacy',
        'subdomain',
        'user_id',
        'username',
        'valid',
    ];

    /**
     * Indicates if this authenticated domain uses automated security.
     */
    public bool $automatic_security;
    /**
     * Indicates whether this authenticated domain uses custom SPF.
     */
    public bool $custom_spf;
    /**
     * Indicates if this is the default authenticated domain.
     */
    public bool $default;
    /**
     * The DNS records used to authenticate the sending domain.
     */
    public \SendGridSDK\Responses\V3\Whitelabel\Domains\DefaultResource\Get\ResponseItem\ResponseItemDnsResponse $dns;
    /**
     * The domain to be authenticated.
     */
    public string $domain;
    /**
     * The ID of the authenticated domain.
     */
    public float $id;
    /**
     * The IPs to be included in the custom SPF record for this authenticated domain.
     */
    public \TypedArray\StringArray $ips;
    /**
     * A Unix epoch timestamp representing the last time of a validation attempt.
     */
    public int $last_validation_attempt_at;
    /**
     * Indicates if this authenticated domain was created using the legacy whitelabel tool. If it is a legacy whitelabel, it will still function, but you'll need to create a new authenticated domain if you need to update it.
     */
    public bool $legacy;
    /**
     * The subdomain or custom return-path to use for this authenticated domain.
     */
    public string $subdomain;
    public \SendGridSDK\Collections\Responses\V3\Whitelabel\Domains\DefaultResource\Get\ResponseItem\ResponseItemSubusersResponseArray $subusers;
    /**
     * The ID of the user that this domain is associated with.
     */
    public float $user_id;
    /**
     * The username that this domain will be associated with.
     */
    public string $username;
    /**
     * Indicates if this is a valid authenticated domain.
     */
    public bool $valid;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'automatic_security' => is_bool($value) ? $this->automatic_security = $value : parent::assignMember($name, $value),
            'custom_spf' => is_bool($value) ? $this->custom_spf = $value : parent::assignMember($name, $value),
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'domain' => is_string($value) ? $this->domain = $value : parent::assignMember($name, $value),
            'id' => is_float($value) ? $this->id = $value : parent::assignMember($name, $value),
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            'last_validation_attempt_at' => is_int($value) ? $this->last_validation_attempt_at = $value : parent::assignMember($name, $value),
            'legacy' => is_bool($value) ? $this->legacy = $value : parent::assignMember($name, $value),
            'subdomain' => is_string($value) ? $this->subdomain = $value : parent::assignMember($name, $value),
            'user_id' => is_float($value) ? $this->user_id = $value : parent::assignMember($name, $value),
            'username' => is_string($value) ? $this->username = $value : parent::assignMember($name, $value),
            'valid' => is_bool($value) ? $this->valid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
