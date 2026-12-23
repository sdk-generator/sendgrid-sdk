<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{Active, Editor};

final class TransactionalTemplatesVersionOutputLean extends DTO
{
    public Active $active;

    public Editor $editor;

    public bool $generate_plain_content;

    public string $html_content;

    public string $id;

    #[Length(max: 100)]
    public string $name;

    public string $plain_content;

    #[Length(max: 255)]
    public string $subject;

    public string $template_id;

    public string $thumbnail_url;

    public string $updated_at;
}
