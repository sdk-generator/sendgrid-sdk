<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ValidateAuthenticatedDomainResponse200ValidationResults extends DTO
{
    public ValidateAuthenticatedDomainResponse200ValidationResultsDkim1 $dkim1;

    public ValidateAuthenticatedDomainResponse200ValidationResultsDkim2 $dkim2;

    public ValidateAuthenticatedDomainResponse200ValidationResultsMailCname $mail_cname;

    public ValidateAuthenticatedDomainResponse200ValidationResultsSpf $spf;
}
