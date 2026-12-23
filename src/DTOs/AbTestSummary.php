<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{McSinglesendsType, WinnerCriteria};

final class AbTestSummary extends DTO
{
    #[Required]
    public string $duration;

    #[Required, NullableField]
    public ?string $expiration_date;

    #[Required]
    public int $test_percentage;

    #[Required]
    public McSinglesendsType $type;

    #[Required]
    public WinnerCriteria $winner_criteria;

    #[Required, NullableField]
    public ?string $winner_selected_at;

    #[Required]
    public string $winning_template_id;
}
