<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class UpdateCampaignBody extends DTO
{
    #[Required]
    public Strings $categories;

    #[Required]
    public string $html_content;

    #[Required]
    public string $plain_content;

    #[Required]
    public string $subject;

    #[Required]
    public string $title;
}
