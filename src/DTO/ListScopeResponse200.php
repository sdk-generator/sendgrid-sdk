<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"scopes":{"uniqueItems":true}}}')]
final class ListScopeResponse200 extends DTO
{
    #[Required]
    public Strings $scopes;
}
