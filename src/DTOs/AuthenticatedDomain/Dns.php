<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AuthenticatedDomain;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AuthenticatedDomain\Dns\{Dkim1, Dkim2, MailCname};

final class Dns extends DTO
{
    #[Required]
    public Dkim1 $dkim1;

    #[Required]
    public Dkim2 $dkim2;

    #[Required]
    public MailCname $mail_cname;
}
