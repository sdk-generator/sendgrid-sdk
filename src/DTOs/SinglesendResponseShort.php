<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McSinglesendsStatus3;

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class SinglesendResponseShort extends DTO
{
    #[Required, NullableField]
    public ?AbTestSummary $abtest;

    #[Required, Items(max: 10)]
    public Strings $categories;

    #[Required]
    public string $created_at;

    #[Required]
    public string $id;

    #[Required]
    public bool $is_abtest;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public string $send_at;

    #[Required]
    public McSinglesendsStatus3 $status;

    #[Required]
    public string $updated_at;
}
