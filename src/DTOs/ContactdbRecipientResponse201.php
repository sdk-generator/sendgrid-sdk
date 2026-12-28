<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Numbers, Strings};
use \SendGridSDK\Collections\ContactdbRecipientResponse201\Errors;

final class ContactdbRecipientResponse201 extends DTO
{
    #[Required]
    public float $error_count;

    public Numbers $error_indices;

    public Errors $errors;

    #[Required]
    public float $new_count;

    #[Required]
    public Strings $persisted_recipients;

    #[Required]
    public float $updated_count;
}
