<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class SeqMetrics extends DTO
{
    #[Required, Range(min: 1, max: 5)]
    public float $bounce_classification;

    #[Required, Range(min: 1, max: 5)]
    public float $bounce_rate;

    #[Required, Range(min: 1, max: 5)]
    public float $engagement_recency;

    #[Required, Range(min: 1, max: 5)]
    public float $open_rate;

    #[Required, Range(min: 1, max: 5)]
    public float $spam_rate;
}
