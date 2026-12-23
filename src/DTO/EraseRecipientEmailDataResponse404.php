<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse404Errors;

final class EraseRecipientEmailDataResponse404 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse404Errors $errors;
}
