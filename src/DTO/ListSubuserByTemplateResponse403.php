<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse403Errors;

final class ListSubuserByTemplateResponse403 extends DTO
{
    public ListSubuserByTemplateResponse403Errors $errors;
}
