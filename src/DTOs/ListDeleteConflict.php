<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDeleteConflictErrors;

final class ListDeleteConflict extends DTO
{
    #[Required]
    public ListDeleteConflictErrors $errors;
}
