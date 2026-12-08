<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\MailboxProviders\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregated_by' => 'aggregated_by',
            'end_date' => 'end_date',
            'mailbox_providers' => 'mailbox_providers',
            'start_date' => 'start_date',
        ],
    ];

    public ?\SendGridSDK\Enums\Aggregated\By3 $aggregated_by;
    public ?string $end_date;
    public ?string $mailbox_providers;
    public string $start_date;

    public function __construct(string $start_date, \SendGridSDK\Enums\Aggregated\By3|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mailbox_providers = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        if ($mailbox_providers !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mailbox_providers = $mailbox_providers;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
