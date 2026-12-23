<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSingleSendResponse200Result;

final class ListSingleSendResponse200 extends DTO
{
    public McSinglesendsMetadata $_metadata;

    public ListSingleSendResponse200Result $result;
}
