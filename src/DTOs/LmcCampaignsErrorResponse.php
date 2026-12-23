<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LmcCampaignsErrorResponseErrors;

final class LmcCampaignsErrorResponse extends DTO
{
    public LmcCampaignsErrorResponseErrors $errors;

    public string $id;
}
