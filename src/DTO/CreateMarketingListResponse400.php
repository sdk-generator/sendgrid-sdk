<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateMarketingListResponse400Errors;

final class CreateMarketingListResponse400 extends DTO
{
    public CreateMarketingListResponse400Errors $errors;
}
