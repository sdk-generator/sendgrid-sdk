<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListScopeResponse401Errors;

final class ListScopeResponse401 extends DTO
{
    #[Required]
    public ListScopeResponse401Errors $errors;
}
