<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse404Errors;

final class ListTemplateResponse404 extends DTO
{
    public ListTemplateResponse404Errors $errors;
}
