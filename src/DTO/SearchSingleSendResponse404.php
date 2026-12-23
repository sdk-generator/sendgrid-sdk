<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchSingleSendResponse404Errors;

final class SearchSingleSendResponse404 extends DTO
{
    public SearchSingleSendResponse404Errors $errors;
}
