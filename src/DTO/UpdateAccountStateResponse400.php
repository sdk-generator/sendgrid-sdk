<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse400Errors;

final class UpdateAccountStateResponse400 extends DTO
{
    #[Required]
    public UpdateAccountStateResponse400Errors $errors;
}
