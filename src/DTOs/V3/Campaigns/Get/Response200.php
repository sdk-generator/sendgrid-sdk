<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCampaignResponse200Result;

final class Response200 extends DTO
{
    public ListCampaignResponse200Result $result;
}
