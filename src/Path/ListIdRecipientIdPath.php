<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ListIdRecipientIdPath extends UriParams
{
    #[Required]
    public int $list_id;

    #[Required]
    public string $recipient_id;
}
