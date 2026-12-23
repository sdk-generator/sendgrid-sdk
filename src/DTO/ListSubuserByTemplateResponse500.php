<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse500Errors;

final class ListSubuserByTemplateResponse500 extends DTO
{
    public ListSubuserByTemplateResponse500Errors $errors;
}
