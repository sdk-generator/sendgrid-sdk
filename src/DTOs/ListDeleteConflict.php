<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDeleteConflict\Errors;

final class ListDeleteConflict extends DTO
{
    #[Required]
    public Errors $errors;
}
