<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Marketing\Singlesends\Categories;

final class Get extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'categories' => [
            'maxItems' => 1000,
            'uniqueItems' => true,
        ],
    ];

    /**
     * list of latest one thousand unique categories associated with all Single Sends in ascending order
     */
    public \TypedArray\StringArray $categories {
        set {
            $this->assigning('categories', $value);
            $this->categories = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'categories' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->categories = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
