<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCategoryResponse500Errors;

final class ListCategoryResponse500 extends DTO
{
    public ListCategoryResponse500Errors $errors;
}
