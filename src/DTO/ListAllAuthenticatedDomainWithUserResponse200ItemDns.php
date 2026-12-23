<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListAllAuthenticatedDomainWithUserResponse200ItemDns extends DTO
{
    #[Required]
    public ListAllAuthenticatedDomainWithUserResponse200ItemDnsDkim1 $dkim1;

    #[Required]
    public ListAllAuthenticatedDomainWithUserResponse200ItemDnsDkim2 $dkim2;

    #[Required]
    public ListAllAuthenticatedDomainWithUserResponse200ItemDnsMailCname $mail_cname;
}
