<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse401Errors;

final class EraseRecipientEmailDataResponse401 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse401Errors $errors;
}
