<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDesignResponse200Result;

final class ListDesignResponse200 extends DTO
{
    public McDesignsMetadata $_metadata;

    public ListDesignResponse200Result $result;
}
