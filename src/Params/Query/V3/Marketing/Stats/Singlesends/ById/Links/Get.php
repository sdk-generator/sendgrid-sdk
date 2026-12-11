<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Stats\Singlesends\ById\Links;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'group_by' => 'csv',
    ];

    protected const array VALIDATION = [
        'group_by' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'ab_phase',
                        'ab_variation',
                    ],
                ],
            ],
        ],
        'page_size' => [
            'minimum' => 1,
            'maximum' => 50,
        ],
    ];

    public ?\SendGridSDK\Enums\PhaseIdEnum $ab_phase_id;
    public ?string $ab_variation_id;
    /** @var list<string>|null */
    public ?array $group_by;
    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $group_by
     */
    public function __construct(\SendGridSDK\Enums\PhaseIdEnum|null|\SDKGenerator\Runtime\Omitted $ab_phase_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ab_variation_id = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $group_by = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ab_phase_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ab_phase_id = $ab_phase_id;
        }
        if ($ab_variation_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ab_variation_id = $ab_variation_id;
        }
        if ($group_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->group_by = $group_by;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        $this->validateLevel('request');
    }
}
