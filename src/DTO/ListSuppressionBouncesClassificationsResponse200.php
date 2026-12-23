<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSuppressionBouncesClassificationsResponse200Result;

final class ListSuppressionBouncesClassificationsResponse200 extends DTO
{
    public ListSuppressionBouncesClassificationsResponse200Result $result;
}
