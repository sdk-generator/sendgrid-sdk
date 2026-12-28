<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Test\SendEmail;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    public string $custom_unsubscribe_url;

    #[Required, Length(min: 1, max: 10)]
    public Strings $emails;

    public string $from_address;

    public int $sender_id;

    public int $suppression_group_id;

    #[Required]
    public string $template_id;

    public string $version_id_override;
}
