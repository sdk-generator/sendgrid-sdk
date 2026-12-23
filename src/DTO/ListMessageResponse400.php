<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMessageResponse400Errors;

final class ListMessageResponse400 extends DTO
{
    #[Required]
    public ListMessageResponse400Errors $errors;
}
