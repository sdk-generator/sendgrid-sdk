<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Mail\Send;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;
use \SendGridSDK\Enums\ContentEncoding;

final class Post extends Headers
{
    #[Wire('Content-Encoding')]
    public ContentEncoding $ContentEncoding;
}
