<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCategoryStatsResponse400Errors;

final class ListCategoryStatsResponse400 extends DTO
{
    public ListCategoryStatsResponse400Errors $errors;
}
