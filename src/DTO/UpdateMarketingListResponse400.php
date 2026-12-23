<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateMarketingListResponse400Errors;

final class UpdateMarketingListResponse400 extends DTO
{
    public UpdateMarketingListResponse400Errors $errors;
}
