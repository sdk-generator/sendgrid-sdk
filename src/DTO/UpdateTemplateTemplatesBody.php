<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UpdateTemplateTemplatesBody extends DTO
{
    #[Length(max: 100)]
    public string $name;
}
