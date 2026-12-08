<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Lists\ById\Contacts;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'contact_ids',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'contact_ids' => 'contact_ids',
        ],
    ];

    protected const array VALIDATION = [
        'contact_ids' => [
            'minLength' => 1,
        ],
    ];

    public string $contact_ids {
        set {
            $this->assigning('contact_ids', $value);
            $this->contact_ids = $value;
        }
    }

    public function __construct(string $contact_ids)
    {
        $this->contact_ids = $contact_ids;
        $this->validateLevel('request');
    }
}
