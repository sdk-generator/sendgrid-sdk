<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateAuthenticatedDomainResponse200ItemDns extends DTO
{
    #[Required]
    public UpdateAuthenticatedDomainResponse200ItemDnsDkim1 $dkim1;

    #[Required]
    public UpdateAuthenticatedDomainResponse200ItemDnsDkim2 $dkim2;

    #[Required]
    public UpdateAuthenticatedDomainResponse200ItemDnsMailCname $mail_cname;
}
