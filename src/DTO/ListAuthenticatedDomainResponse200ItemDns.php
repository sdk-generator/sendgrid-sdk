<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListAuthenticatedDomainResponse200ItemDns extends DTO
{
    #[Required]
    public ListAuthenticatedDomainResponse200ItemDnsDkim1 $dkim1;

    #[Required]
    public ListAuthenticatedDomainResponse200ItemDnsDkim2 $dkim2;

    #[Required]
    public ListAuthenticatedDomainResponse200ItemDnsMailCname $mail_cname;
}
