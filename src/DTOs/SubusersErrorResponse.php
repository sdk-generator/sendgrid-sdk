<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SubusersErrorResponse\Errors;

final class SubusersErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
