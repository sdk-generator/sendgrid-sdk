<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

#[Schema('{"properties":{"emails":{"uniqueItems":true}}}')]
final class SendTestMarketingEmailBody extends DTO
{
    public string $custom_unsubscribe_url;

    #[Required, Items(min: 1, max: 10)]
    public Strings $emails;

    public string $from_address;

    public int $sender_id;

    public int $suppression_group_id;

    #[Required]
    public string $template_id;

    public string $version_id_override;
}
