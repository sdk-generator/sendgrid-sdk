<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LmcContactdbErrorResponseErrors;

final class LmcContactdbErrorResponse extends DTO
{
    public LmcContactdbErrorResponseErrors $errors;

    public string $id;
}
