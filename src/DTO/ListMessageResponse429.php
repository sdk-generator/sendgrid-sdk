<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMessageResponse429Errors;

final class ListMessageResponse429 extends DTO
{
    public ListMessageResponse429Errors $errors;
}
