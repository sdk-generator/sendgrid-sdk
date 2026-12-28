<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LmcCampaignsErrorResponse\Errors;

final class LmcCampaignsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
