<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RecipientsDataErasureErrorV1Array;

final class Response400 extends DTO
{
    #[Required]
    public RecipientsDataErasureErrorV1Array $errors;
}
