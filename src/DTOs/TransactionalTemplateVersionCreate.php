<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{Active, Editor};

final class TransactionalTemplateVersionCreate extends DTO
{
    public Active $active;

    public Editor $editor;

    public bool $generate_plain_content;

    #[Length(max: 1048576)]
    public string $html_content;

    #[Required, Length(max: 100)]
    public string $name;

    #[Length(max: 1048576)]
    public string $plain_content;

    #[Required, Length(max: 255)]
    public string $subject;

    public string $test_data;
}
