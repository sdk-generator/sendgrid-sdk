<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SegmentSummary extends DTO
{
    #[Required]
    public int $contacts_count;

    #[Required]
    public string $created_at;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    #[Length(min: 1, max: 100)]
    public string $name;

    public string $next_sample_update;

    #[Length(min: 36, max: 36)]
    public string $parent_list_id;

    #[Required]
    public string $sample_updated_at;

    #[Required]
    public string $updated_at;
}
