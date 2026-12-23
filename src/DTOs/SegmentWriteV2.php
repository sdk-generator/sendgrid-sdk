<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"parent_list_ids":{"uniqueItems":true}}}')]
final class SegmentWriteV2 extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public Strings $parent_list_ids;

    #[Required]
    public string $query_dsl;
}
