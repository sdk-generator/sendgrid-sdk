<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LmcContactdbErrorResponse\Errors;

final class LmcContactdbErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
