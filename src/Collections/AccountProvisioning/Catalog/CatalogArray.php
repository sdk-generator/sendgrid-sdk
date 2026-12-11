<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\AccountProvisioning\Catalog;

/** @extends \TypedArray\TypedArray<\SendGridSDK\DTOs\AccountProvisioning\Catalog\CatalogDTO> */
final class CatalogArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\AccountProvisioning\Catalog\CatalogDTO::class;
}
