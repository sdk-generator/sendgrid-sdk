<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response200\ValidationResults\{
    Dkim1, Dkim2, MailCname, Spf
};

final class ValidationResults extends DTO
{
    public Dkim1 $dkim1;

    public Dkim2 $dkim2;

    public MailCname $mail_cname;

    public Spf $spf;
}
