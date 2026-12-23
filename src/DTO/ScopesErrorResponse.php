<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScopesErrorResponseErrors;

final class ScopesErrorResponse extends DTO
{
    public ScopesErrorResponseErrors $errors;

    public string $id;
}
