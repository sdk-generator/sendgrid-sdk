<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse403Errors;

final class Response403 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse403Errors $errors;
}
