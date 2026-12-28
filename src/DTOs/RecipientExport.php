<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\LmcContactdbStatus;

final class RecipientExport extends DTO
{
    public LmcContactdbMetadata $_metadata;

    public string $completed_at;

    #[Required]
    public string $created_at;

    #[Required]
    public string $expires_at;

    #[Required]
    public string $id;

    public string $message;

    public int $recipient_count;

    #[Required]
    public LmcContactdbStatus $status;

    #[Required]
    public string $updated_at;

    public Strings $urls;
}
