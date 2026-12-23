<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ContactImportResults extends DTO
{
    public float $created_count;

    public float $deleted_count;

    public float $errored_count;

    public string $errors_url;

    public float $requested_count;

    public float $updated_count;
}
