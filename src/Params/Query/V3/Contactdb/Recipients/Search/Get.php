<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Contactdb\Recipients\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            '{field_name}' => 'Field_name',
        ],
    ];

    protected const array PROPERTY_MAP = [
        '{field_name}' => 'Field_name',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'Field_name' => '{field_name}',
    ];

    public ?string $Field_name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Field_name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Field_name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Field_name = $Field_name;
        }
        $this->validateLevel('request');
    }
}
