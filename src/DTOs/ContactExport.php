<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McContactsStatus;

final class ContactExport extends DTO
{
    public McContactsMetadata $_metadata;

    public string $completed_at;

    public int $contact_count;

    #[Required]
    public string $created_at;

    #[Required]
    public string $expires_at;

    #[Required]
    public string $id;

    public string $message;

    #[Required]
    public McContactsStatus $status;

    #[Required]
    public string $updated_at;

    public Strings $urls;
}
