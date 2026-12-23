<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMarketingListResponse200Result;
use \SendGridSDK\DTOs\McListsMetadata;

final class Response200 extends DTO
{
    public McListsMetadata $_metadata;

    public ListMarketingListResponse200Result $result;
}
