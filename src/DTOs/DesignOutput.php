<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Editor;

final class DesignOutput extends DTO
{
    public Editor $editor;

    #[Required, Length(max: 1048576)]
    public string $html_content;

    public string $name;

    #[Length(max: 1048576)]
    public string $plain_content;
}
