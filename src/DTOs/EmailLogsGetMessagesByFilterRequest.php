<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class EmailLogsGetMessagesByFilterRequest extends DTO
{
    #[Range(min: 1, max: 1000)]
    public int $limit;

    public string $query;

    #[Length(max: 1)]
    public Strings $subusers;
}
