<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteMarketingListResponse404Errors;

final class DeleteMarketingListResponse404 extends DTO
{
    #[Required]
    public DeleteMarketingListResponse404Errors $errors;
}
