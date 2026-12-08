<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Segments\Resource20\BySegmentId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'contacts_sample' => 'contacts_sample',
        ],
    ];

    public ?bool $contacts_sample;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $contacts_sample = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($contacts_sample !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->contacts_sample = $contacts_sample;
        }
        $this->validateLevel('request');
    }
}
