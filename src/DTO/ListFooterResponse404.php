<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse404Errors;

final class ListFooterResponse404 extends DTO
{
    public ListFooterResponse404Errors $errors;
}
