<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSuppressionBouncesClassificationsResponse200Result;

final class Response200 extends DTO
{
    public ListSuppressionBouncesClassificationsResponse200Result $result;
}
