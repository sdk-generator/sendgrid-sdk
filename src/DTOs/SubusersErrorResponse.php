<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SubusersErrorResponseErrors;

final class SubusersErrorResponse extends DTO
{
    public SubusersErrorResponseErrors $errors;

    public string $id;
}
