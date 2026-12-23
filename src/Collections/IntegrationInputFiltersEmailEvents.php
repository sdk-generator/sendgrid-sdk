<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\IntegrationsItems1;
use \TypedArray\TypedCollection;

final class IntegrationInputFiltersEmailEvents extends TypedCollection
{
    protected IntegrationsItems1 $type;
}
