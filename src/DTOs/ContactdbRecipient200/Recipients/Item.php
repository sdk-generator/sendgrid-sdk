<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ContactdbRecipient200\Recipients;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbRecipient200RecipientsItemCustomFields;

final class Item extends DTO
{
    public float $created_at;

    public ContactdbRecipient200RecipientsItemCustomFields $custom_fields;

    #[Required]
    public string $email;

    public ?string $first_name;

    public string $id;

    public ?float $last_clicked;

    public ?float $last_emailed;

    public ?string $last_name;

    public ?float $last_opened;

    public float $updated_at;
}
