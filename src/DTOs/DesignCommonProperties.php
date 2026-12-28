<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\Editor;

final class DesignCommonProperties extends DTO
{
    #[Length(max: 10)]
    public Strings $categories;

    public Editor $editor;

    public bool $generate_plain_content;

    public string $name;

    #[Length(max: 5000)]
    public string $subject;
}
