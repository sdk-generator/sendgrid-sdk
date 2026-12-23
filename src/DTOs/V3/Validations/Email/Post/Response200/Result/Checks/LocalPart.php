<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result\Checks;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LocalPart extends DTO
{
    #[Required]
    public bool $is_suspected_role_address;
}
