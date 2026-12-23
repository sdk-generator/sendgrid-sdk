<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse403Errors;

final class ListFooterResponse403 extends DTO
{
    public ListFooterResponse403Errors $errors;
}
