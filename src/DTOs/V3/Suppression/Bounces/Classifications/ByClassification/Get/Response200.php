<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSuppressionBouncesClassificationsResponse200Result;

final class Response200 extends DTO
{
    public GetSuppressionBouncesClassificationsResponse200Result $result;
}
