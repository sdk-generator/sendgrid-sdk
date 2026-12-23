<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class ListCategoryResponse200 extends DTO
{
    #[Items(max: 1000)]
    public Strings $categories;
}
