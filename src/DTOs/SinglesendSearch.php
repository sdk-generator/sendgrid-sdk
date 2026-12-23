<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{SinglesendSearchStatus, Strings};

#[Schema('{"properties":{"categories":{"uniqueItems":true},"status":{"uniqueItems":true}}}')]
final class SinglesendSearch extends DTO
{
    public Strings $categories;

    #[Length(min: 1, max: 100)]
    public string $name;

    public SinglesendSearchStatus $status;
}
