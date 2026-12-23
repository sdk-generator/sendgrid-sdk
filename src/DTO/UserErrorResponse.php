<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UserErrorResponseErrors;

final class UserErrorResponse extends DTO
{
    public UserErrorResponseErrors $errors;

    public string $id;
}
