<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McStatsErrorResponseErrors;

final class McStatsErrorResponse extends DTO
{
    public McStatsErrorResponseErrors $errors;

    public string $id;
}
