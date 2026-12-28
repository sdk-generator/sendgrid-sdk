<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post\Response200\ValidationResults\{DomainCname, OwnerCname};

final class ValidationResults extends DTO
{
    #[Required]
    public DomainCname $domain_cname;

    public OwnerCname $owner_cname;
}
