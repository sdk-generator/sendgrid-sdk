<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse403Errors;

final class EraseRecipientEmailDataResponse403 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse403Errors $errors;
}
