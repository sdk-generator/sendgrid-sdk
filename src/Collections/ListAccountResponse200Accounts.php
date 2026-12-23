<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AccountProvisioningAccount;
use \TypedArray\TypedCollection;

final class ListAccountResponse200Accounts extends TypedCollection
{
    protected AccountProvisioningAccount $type;
}
