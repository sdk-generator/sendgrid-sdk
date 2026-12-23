<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse500Errors;

final class Response500 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse500Errors $errors;
}
