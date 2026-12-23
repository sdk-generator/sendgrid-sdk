<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegmentsErrorResponseErrors;

final class McSegmentsErrorResponse extends DTO
{
    public McSegmentsErrorResponseErrors $errors;

    public string $id;
}
