<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthenticatedDomainDns extends DTO
{
    #[Required]
    public AuthenticatedDomainDnsDkim1 $dkim1;

    #[Required]
    public AuthenticatedDomainDnsDkim2 $dkim2;

    #[Required]
    public AuthenticatedDomainDnsMailCname $mail_cname;
}
