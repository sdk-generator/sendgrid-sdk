<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateMarketingListResponse400Errors;

final class Response400 extends DTO
{
    public CreateMarketingListResponse400Errors $errors;
}
