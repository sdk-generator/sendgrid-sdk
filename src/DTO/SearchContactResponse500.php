<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse500Errors;

final class SearchContactResponse500 extends DTO
{
    public SearchContactResponse500Errors $errors;
}
