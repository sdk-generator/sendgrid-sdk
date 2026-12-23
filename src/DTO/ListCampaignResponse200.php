<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCampaignResponse200Result;

final class ListCampaignResponse200 extends DTO
{
    public ListCampaignResponse200Result $result;
}
