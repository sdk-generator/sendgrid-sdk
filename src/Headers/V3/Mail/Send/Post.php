<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Mail\Send;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'Content-Encoding' => 'ContentEncoding',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'Content-Encoding' => 'ContentEncoding',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'ContentEncoding' => 'Content-Encoding',
    ];

    public ?\SendGridSDK\Enums\ContentEncoding $ContentEncoding;

    public function __construct(\SendGridSDK\Enums\ContentEncoding|null|\SDKGenerator\Runtime\Omitted $ContentEncoding = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ContentEncoding !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContentEncoding = $ContentEncoding;
        }
        $this->validateLevel('request');
    }
}
