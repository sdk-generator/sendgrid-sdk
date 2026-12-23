<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateBrandedLinkResponse200ValidationResults extends DTO
{
    #[Required]
    public ValidateBrandedLinkResponse200ValidationResultsDomainCname $domain_cname;

    public ValidateBrandedLinkResponse200ValidationResultsOwnerCname $owner_cname;
}
