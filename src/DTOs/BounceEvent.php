<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};
use \SendGridSDK\Enums\{BounceClassification, CertificateError, LogsBounceType, TlsEnabled};

final class BounceEvent extends DTO
{
    public int $asm_group_id;

    public BounceClassification $bounce_classification;

    public EmailCategories $category;

    public CertificateError $cert_err;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'bounce';

    public string $ip;

    public string $reason;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Wire('smtp-id')]
    public string $smtpId;

    #[Pattern('^([245]\\.[01234567]\\.[01234567]|[1-5][0-9][0-9])$')]
    public string $status;

    #[Required]
    public int $timestamp;

    public TlsEnabled $tls;

    #[Required]
    public LogsBounceType $type;
}
