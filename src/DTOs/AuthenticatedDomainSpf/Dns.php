<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AuthenticatedDomainSpf;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf\Dns\{Dkim, DomainSpf, MailServer, SubdomainSpf};

final class Dns extends DTO
{
    #[Required]
    public Dkim $dkim;

    #[Required]
    public DomainSpf $domain_spf;

    #[Required]
    public MailServer $mail_server;

    #[Required]
    public SubdomainSpf $subdomain_spf;
}
