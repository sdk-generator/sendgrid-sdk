<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Designs\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Patch extends DTO
{
    #[Length(max: 10)]
    public Strings $categories;

    public bool $generate_plain_content;

    #[Length(max: 1048576)]
    public string $html_content;

    #[Length(max: 100)]
    public string $name;

    #[Length(max: 1048576)]
    public string $plain_content;

    #[Length(max: 5000)]
    public string $subject;
}
