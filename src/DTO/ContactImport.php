<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ContactImport extends DTO
{
    public string $finished_at;

    public string $id;

    public string $job_type;

    public ContactImportResults $results;

    public string $started_at;

    public string $status;
}
