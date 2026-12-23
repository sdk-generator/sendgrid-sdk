<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AdvancedStatsMailboxProvider extends DTO
{
    public int $blocks;

    public int $bounces;

    public int $deferred;

    public int $delivered;

    public int $drops;

    public int $processed;

    public int $requests;

    public int $spam_reports;
}
