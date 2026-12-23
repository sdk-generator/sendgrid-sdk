<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class EmailDnsRecordBody extends DTO
{
    #[Required, Range(min: 0)]
    public int $domain_id;

    #[Required]
    public string $email;

    #[Required, Range(min: 0)]
    public int $link_id;

    public string $message;
}
