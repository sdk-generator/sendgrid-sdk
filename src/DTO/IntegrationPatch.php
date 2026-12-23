<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Destination1;

final class IntegrationPatch extends DTO
{
    public Destination1 $destination;

    public IntegrationPatchFilters $filters;

    public string $label;

    public IntegrationPatchProperties $properties;
}
