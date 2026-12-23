<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse400Errors;

final class SearchContactResponse400 extends DTO
{
    public SearchContactResponse400Errors $errors;
}
