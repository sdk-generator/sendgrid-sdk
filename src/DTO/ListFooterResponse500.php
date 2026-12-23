<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse500Errors;

final class ListFooterResponse500 extends DTO
{
    public ListFooterResponse500Errors $errors;
}
