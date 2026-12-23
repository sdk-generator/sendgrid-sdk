<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPreBuiltDesignResponse200Result;

final class ListPreBuiltDesignResponse200 extends DTO
{
    public McDesignsMetadata $_metadata;

    public ListPreBuiltDesignResponse200Result $result;
}
