<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\IntegrationsItems;
use \TypedArray\TypedCollection;

final class IntegrationPatchFiltersEmailEvents extends TypedCollection
{
    protected IntegrationsItems $type;
}
