<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccessActivityResponse500Errors;

final class ListAccessActivityResponse500 extends DTO
{
    public ListAccessActivityResponse500Errors $errors;
}
