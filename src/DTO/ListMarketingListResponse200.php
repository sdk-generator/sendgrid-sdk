<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMarketingListResponse200Result;

final class ListMarketingListResponse200 extends DTO
{
    public McListsMetadata $_metadata;

    public ListMarketingListResponse200Result $result;
}
