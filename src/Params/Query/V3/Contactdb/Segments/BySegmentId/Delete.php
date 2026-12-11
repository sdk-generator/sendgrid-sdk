<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Contactdb\Segments\BySegmentId;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $delete_contacts;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $delete_contacts = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($delete_contacts !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->delete_contacts = $delete_contacts;
        }
        $this->validateLevel('request');
    }
}
