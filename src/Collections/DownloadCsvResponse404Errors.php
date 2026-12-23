<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DownloadCsvResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class DownloadCsvResponse404Errors extends TypedCollection
{
    protected DownloadCsvResponse404ErrorsItem $type;
}
