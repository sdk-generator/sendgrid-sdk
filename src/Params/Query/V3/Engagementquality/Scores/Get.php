<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Engagementquality\Scores;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'from',
        'to',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $from;
    public string $to;

    public function __construct(string $from, string $to)
    {
        $this->from = $from;
        $this->to = $to;
        $this->validateLevel('request');
    }
}
