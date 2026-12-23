<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse400Errors;

final class ListSubuserByTemplateResponse400 extends DTO
{
    public ListSubuserByTemplateResponse400Errors $errors;
}
