<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSuppressionBouncesClassificationsResponse200Result;

final class GetSuppressionBouncesClassificationsResponse200 extends DTO
{
    public GetSuppressionBouncesClassificationsResponse200Result $result;
}
