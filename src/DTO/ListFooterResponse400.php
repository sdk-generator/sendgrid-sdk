<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse400Errors;

final class ListFooterResponse400 extends DTO
{
    public ListFooterResponse400Errors $errors;
}
