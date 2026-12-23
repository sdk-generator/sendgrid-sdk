<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{FullSegmentContactsSample, Strings};

#[Schema('{"properties":{"parent_list_ids":{"uniqueItems":true}}}')]
final class FullSegment extends DTO
{
    #[Required]
    public int $contacts_count;

    #[Required]
    public FullSegmentContactsSample $contacts_sample;

    #[Required]
    public string $created_at;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public string $next_sample_update;

    #[Length(min: 36, max: 36)]
    public string $parent_list_id;

    public Strings $parent_list_ids;

    #[Required]
    public string $query_dsl;

    public stdClass $query_json;

    #[Required]
    public string $sample_updated_at;

    #[Required]
    public string $updated_at;
}
