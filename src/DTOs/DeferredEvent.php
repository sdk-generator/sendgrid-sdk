<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};
use \SendGridSDK\Enums\{CertificateError, TlsEnabled};

final class DeferredEvent extends DTO
{
    public int $asm_group_id;

    #[Required, Pattern('^[0-9]+$')]
    public string $attempt;

    public EmailCategories $category;

    public CertificateError $cert_err;

    public CustomArgs $custom_args;

    #[Pattern('^.+\\..+$')]
    public string $domain;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'deferred';

    public string $from;

    public string $ip;

    #[Required]
    public string $response;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Wire('smtp-id'), Required]
    public string $smtpId;

    #[Required]
    public int $timestamp;

    public TlsEnabled $tls;
}
