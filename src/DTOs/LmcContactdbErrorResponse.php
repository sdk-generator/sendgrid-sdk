<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LmcContactdbErrorResponseErrors;

final class LmcContactdbErrorResponse extends DTO
{
    public LmcContactdbErrorResponseErrors $errors;

    public string $id;
}
