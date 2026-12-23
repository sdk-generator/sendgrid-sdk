<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Categories\Get;

use \SDKRuntime\Attributes\{Items, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Items(max: 1000)]
    public Strings $categories;
}
