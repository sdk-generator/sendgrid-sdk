<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\Integration\Filters;

use \SendGridSDK\Enums\IntegrationsItems2;
use \TypedArray\TypedCollection;

final class EmailEvents extends TypedCollection
{
    protected IntegrationsItems2 $type;
}
