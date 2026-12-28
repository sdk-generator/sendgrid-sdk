<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScopesErrorResponse\Errors;

final class ScopesErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
