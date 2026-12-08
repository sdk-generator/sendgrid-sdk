<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Contacts;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'delete_all_contacts' => 'delete_all_contacts',
            'ids' => 'ids',
        ],
    ];

    public ?string $delete_all_contacts;
    public ?string $ids;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $delete_all_contacts = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($delete_all_contacts !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->delete_all_contacts = $delete_all_contacts;
        }
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        $this->validateLevel('request');
    }
}
