<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IntegrationPatch\Filters;

use \SendGridSDK\Enums\IntegrationsItems;
use \TypedArray\TypedCollection;

final class EmailEvents extends TypedCollection
{
    protected IntegrationsItems $type;
}
