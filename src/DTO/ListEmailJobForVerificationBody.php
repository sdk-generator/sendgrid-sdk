<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailValidationFileType;

final class ListEmailJobForVerificationBody extends DTO
{
    #[Required]
    public EmailValidationFileType $file_type;
}
