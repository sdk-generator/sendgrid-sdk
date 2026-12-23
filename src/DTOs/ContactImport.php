<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\ContactImport\Results;

final class ContactImport extends DTO
{
    public string $finished_at;

    public string $id;

    public string $job_type;

    public Results $results;

    public string $started_at;

    public string $status;
}
