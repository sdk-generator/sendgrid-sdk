<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListCreditResponse200 extends DTO
{
    #[Required]
    public string $last_reset;

    #[Required]
    public string $next_reset;

    #[Required]
    public int $overage;

    #[Required]
    public int $remain;

    #[Required]
    public string $reset_frequency;

    #[Required]
    public int $total;

    #[Required]
    public int $used;
}
