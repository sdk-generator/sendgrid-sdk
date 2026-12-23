<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EraseRecipientEmailDataResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public EraseRecipientEmailDataResponse404Errors $errors;
}
