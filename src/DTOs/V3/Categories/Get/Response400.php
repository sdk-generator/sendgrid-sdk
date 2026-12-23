<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Categories\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCategoryStatsResponse400Errors;

final class Response400 extends DTO
{
    public ListCategoryStatsResponse400Errors $errors;
}
