<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IntegrationInput\Filters;

use \SendGridSDK\Enums\IntegrationsItems1;
use \TypedArray\TypedCollection;

final class EmailEvents extends TypedCollection
{
    protected IntegrationsItems1 $type;
}
