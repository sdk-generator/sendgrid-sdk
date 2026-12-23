<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse400Errors;

final class ListAccountResponse400 extends DTO
{
    #[Required]
    public ListAccountResponse400Errors $errors;
}
