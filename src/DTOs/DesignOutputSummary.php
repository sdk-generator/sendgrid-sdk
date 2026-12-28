<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Editor;

final class DesignOutputSummary extends DTO
{
    public string $created_at;

    public Editor $editor;

    public string $id;

    public string $name;

    public string $thumbnail_url;

    public string $updated_at;
}
