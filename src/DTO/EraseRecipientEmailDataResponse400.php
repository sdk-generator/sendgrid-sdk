<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse400Errors;

final class EraseRecipientEmailDataResponse400 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse400Errors $errors;
}
