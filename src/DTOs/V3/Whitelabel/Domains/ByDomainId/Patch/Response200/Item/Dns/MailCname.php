<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch\Response200\Item\Dns;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MailCname extends DTO
{
    #[Required]
    public string $data;

    #[Required]
    public string $host;

    #[Required]
    public string $type;

    #[Required]
    public bool $valid;
}
