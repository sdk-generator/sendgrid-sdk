<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\TransactionalTemplateVersionOutputWarnings;
use \SendGridSDK\Enums\{Active1, Editor1};

final class TransactionalTemplateVersionOutput extends DTO
{
    public Active1 $active;

    public Editor1 $editor;

    public bool $generate_plain_content;

    public string $html_content;

    public string $id;

    #[Required, Length(max: 100)]
    public string $name;

    public string $plain_content;

    #[Required, Length(max: 255)]
    public string $subject;

    public string $template_id;

    public string $test_data;

    public string $thumbnail_url;

    public string $updated_at;

    public TransactionalTemplateVersionOutputWarnings $warnings;
}
