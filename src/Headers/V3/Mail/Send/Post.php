<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Mail\Send;

final class Post extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('Content-Encoding')]
    public ?\SendGridSDK\Enums\ContentEncodingEnum $ContentEncoding;

    public function __construct(\SendGridSDK\Enums\ContentEncodingEnum|null|\SDKGenerator\Runtime\Omitted $ContentEncoding = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ContentEncoding !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContentEncoding = $ContentEncoding;
        }
        $this->validateLevel('request');
    }
}
