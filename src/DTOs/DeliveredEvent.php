<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};
use \SendGridSDK\Enums\{CertificateError, TlsEnabled};

final class DeliveredEvent extends DTO
{
    public int $asm_group_id;

    public EmailCategories $category;

    public CertificateError $cert_err;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'delivered';

    #[Required]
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
