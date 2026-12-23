<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListDefaultAuthenticatedDomainResponse200ItemDns extends DTO
{
    #[Required]
    public ListDefaultAuthenticatedDomainResponse200ItemDnsDkim1 $dkim1;

    #[Required]
    public ListDefaultAuthenticatedDomainResponse200ItemDnsDkim2 $dkim2;

    #[Required]
    public ListDefaultAuthenticatedDomainResponse200ItemDnsMailCname $mail_cname;
}
