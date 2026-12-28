<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Recipients\ByRecipientId;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
