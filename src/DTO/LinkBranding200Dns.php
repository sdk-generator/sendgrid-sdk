<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LinkBranding200Dns extends DTO
{
    #[Required]
    public LinkBranding200DnsDomainCname $domain_cname;

    public LinkBranding200DnsOwnerCname $owner_cname;
}
