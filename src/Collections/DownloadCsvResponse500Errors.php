<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DownloadCsvResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DownloadCsvResponse500Errors extends TypedCollection
{
    protected DownloadCsvResponse500ErrorsItem $type;
}
