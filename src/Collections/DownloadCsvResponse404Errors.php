<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Messages\Download\ByDownloadUuid\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class DownloadCsvResponse404Errors extends TypedCollection
{
    protected Item $type;
}
