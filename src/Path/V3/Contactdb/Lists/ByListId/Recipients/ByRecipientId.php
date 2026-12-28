<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Contactdb\Lists\ByListId\Recipients;

use \SDKRuntime\Request\UriParams;

final class ByRecipientId extends UriParams
{
    public int $list_id;

    public string $recipient_id;
}
