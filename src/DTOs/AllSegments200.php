<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"parent_list_ids":{"uniqueItems":true}}}')]
final class AllSegments200 extends DTO
{
    public McSegments20Metadata $_metadata;

    #[Required]
    public int $contacts_count;

    #[Required]
    public string $created_at;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    #[Required]
    public string $next_sample_update;

    #[Required]
    public Strings $parent_list_ids;

    #[Required]
    public string $query_version;

    #[Required]
    public string $sample_updated_at;

    #[Required]
    public SegmentStatusResponse $status;

    #[Required]
    public string $updated_at;
}
