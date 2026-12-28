<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\InvalidDeleteRequestArray;

final class Response400 extends DTO
{
    public InvalidDeleteRequestArray $errors;
}
