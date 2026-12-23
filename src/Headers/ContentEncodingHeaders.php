<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;
use \SendGridSDK\Enums\ContentEncoding;

final class ContentEncodingHeaders extends Headers
{
    #[Wire('Content-Encoding')]
    public ContentEncoding $ContentEncoding;
}
