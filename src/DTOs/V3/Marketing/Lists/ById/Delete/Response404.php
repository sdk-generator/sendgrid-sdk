<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\ById\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteMarketingListResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public DeleteMarketingListResponse404Errors $errors;
}
