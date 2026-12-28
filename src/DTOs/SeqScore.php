<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class SeqScore extends DTO
{
    public string $date;

    public SeqMetrics $metrics;

    #[Range(min: 1, max: 5)]
    public float $score;

    #[Required]
    public string $user_id;

    public string $username;
}
