<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthenticatedDomainSpfDns extends DTO
{
    #[Required]
    public AuthenticatedDomainSpfDnsDkim $dkim;

    #[Required]
    public AuthenticatedDomainSpfDnsDomainSpf $domain_spf;

    #[Required]
    public AuthenticatedDomainSpfDnsMailServer $mail_server;

    #[Required]
    public AuthenticatedDomainSpfDnsSubdomainSpf $subdomain_spf;
}
