<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse401Errors;

final class ListFooterResponse401 extends DTO
{
    public ListFooterResponse401Errors $errors;
}
