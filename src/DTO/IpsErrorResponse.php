<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpsErrorResponseErrors;

final class IpsErrorResponse extends DTO
{
    public IpsErrorResponseErrors $errors;

    public string $id;
}
