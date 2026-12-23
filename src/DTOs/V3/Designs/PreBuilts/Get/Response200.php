<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Designs\PreBuilts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListPreBuiltDesignResponse200Result;
use \SendGridSDK\DTOs\McDesignsMetadata;

final class Response200 extends DTO
{
    public McDesignsMetadata $_metadata;

    public ListPreBuiltDesignResponse200Result $result;
}
