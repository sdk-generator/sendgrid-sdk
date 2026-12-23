<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse500Errors;

final class EraseRecipientEmailDataResponse500 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse500Errors $errors;
}
