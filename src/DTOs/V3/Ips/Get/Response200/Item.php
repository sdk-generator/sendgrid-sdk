<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Get\Response200;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Item extends DTO
{
    #[Required, NullableField]
    public ?int $assigned_at;

    #[Required]
    public string $ip;

    #[Required]
    public Strings $pools;

    public string $rdns;

    #[Required, NullableField]
    public ?float $start_date;

    #[Required]
    public Strings $subusers;

    #[Required]
    public bool $warmup;

    #[Required]
    public bool $whitelabeled;
}
