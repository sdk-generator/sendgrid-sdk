<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Bounce;

/**
 * bounce
 */
final class Event extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
        'event',
        'sg_event_id',
        'sg_message_id',
        'timestamp',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The ID of the ASM (Advanced Suppression Manager) group associated with the message
     */
    public int $asm_group_id;
    public \SendGridSDK\Enums\Classification\BounceEnum $bounce_classification;
    /**
     * Message categories
     */
    public \TypedArray\StringArray $category;
    public \SendGridSDK\Enums\CertificateErrorEnum $cert_err;
    public \SendGridSDK\DTOs\Custom\Args $custom_args;
    /**
     * Recipient email address.
     *
     */
    public string $email;
    public \SendGridSDK\Enums\EventEnum $event;
    /**
     * IPv4 or IPv6 address
     */
    public string $ip;
    /**
     * SMTP response code and message indicating the reason the delivery succeeded or failed
     */
    public string $reason;
    /**
     * SendGrid Event ID, a string that uniquely identifies the event
     */
    public string $sg_event_id;
    /**
     * SendGrid Message ID, a string that uniquely identifies the message
     */
    public string $sg_message_id;
    /**
     * SMTP ID associated with the message
     */
    #[\SDKGenerator\Runtime\Wire('smtp-id')]
    public string $smtpId;
    /**
     * SMTP status code associated with the bounce
     */
    public string $status;
    /**
     * Unix timestamp
     */
    public int $timestamp;
    public \SendGridSDK\Enums\TlsEnabledEnum $tls;
    public \SendGridSDK\Enums\BounceTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'asm_group_id' => is_int($value) ? $this->asm_group_id = $value : parent::assignMember($name, $value),
            'bounce_classification' => is_string($value) ? $this->bounce_classification = \SendGridSDK\Enums\Classification\BounceEnum::from($value) : parent::assignMember($name, $value),
            'category' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->category = $list : parent::assignMember($name, $value),
            'cert_err' => is_string($value) ? $this->cert_err = \SendGridSDK\Enums\CertificateErrorEnum::from($value) : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'event' => is_string($value) ? $this->event = \SendGridSDK\Enums\EventEnum::from($value) : parent::assignMember($name, $value),
            'ip' => is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            'sg_event_id' => is_string($value) ? $this->sg_event_id = $value : parent::assignMember($name, $value),
            'sg_message_id' => is_string($value) ? $this->sg_message_id = $value : parent::assignMember($name, $value),
            'smtp-id' => is_string($value) ? $this->smtpId = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'timestamp' => is_int($value) ? $this->timestamp = $value : parent::assignMember($name, $value),
            'tls' => is_int($value) ? $this->tls = \SendGridSDK\Enums\TlsEnabledEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \SendGridSDK\Enums\BounceTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
