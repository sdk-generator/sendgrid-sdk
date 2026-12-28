<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\LinkBranding200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\LinkBranding200\Dns\{DomainCname, OwnerCname};

final class Dns extends DTO
{
    #[Required]
    public DomainCname $domain_cname;

    public OwnerCname $owner_cname;
}
