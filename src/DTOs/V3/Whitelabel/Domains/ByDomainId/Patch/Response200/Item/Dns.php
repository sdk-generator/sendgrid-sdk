<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch\Response200\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch\Response200\Item\Dns\{Dkim1, Dkim2, MailCname};

final class Dns extends DTO
{
    #[Required]
    public Dkim1 $dkim1;

    #[Required]
    public Dkim2 $dkim2;

    #[Required]
    public MailCname $mail_cname;
}
