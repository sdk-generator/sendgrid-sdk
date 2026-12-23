<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Segment2xxContactsSample, Strings};

#[Schema('{"properties":{"parent_list_ids":{"uniqueItems":true}}}')]
final class Segment2xx extends DTO
{
    #[Required]
    public int $contacts_count;

    #[Required]
    public Segment2xxContactsSample $contacts_sample;

    #[Required]
    public string $created_at;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    public string $last_refreshed_at;

    public int $max_refreshes;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    #[Required]
    public string $next_sample_update;

    #[Required]
    public Strings $parent_list_ids;

    #[Required]
    public string $query_dsl;

    #[Required]
    public string $query_version;

    public int $refreshes_used;

    #[Required]
    public string $sample_updated_at;

    #[Required]
    public SegmentStatusResponse $status;

    #[Required]
    public string $updated_at;
}
