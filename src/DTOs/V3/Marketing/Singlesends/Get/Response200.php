<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSingleSendResponse200Result;
use \SendGridSDK\DTOs\McSinglesendsMetadata;

final class Response200 extends DTO
{
    public McSinglesendsMetadata $_metadata;

    public ListSingleSendResponse200Result $result;
}
