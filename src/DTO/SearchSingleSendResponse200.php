<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchSingleSendResponse200Result;

final class SearchSingleSendResponse200 extends DTO
{
    public McSinglesendsMetadata $_metadata;

    public SearchSingleSendResponse200Result $result;
}
