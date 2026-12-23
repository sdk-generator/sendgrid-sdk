<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Disposition;

final class SendMailBodyAttachmentsItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $content;

    public string $content_id;

    public Disposition $disposition;

    #[Required]
    public string $filename;

    #[Length(min: 1)]
    public string $type;
}
