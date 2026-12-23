<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Jobs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailValidationFileType;

final class Put extends DTO
{
    #[Required]
    public EmailValidationFileType $file_type;
}
