<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyTrackingSettings extends DTO
{
    public SendMailBodyTrackingSettingsClickTracking $click_tracking;

    public SendMailBodyTrackingSettingsGanalytics $ganalytics;

    public SendMailBodyTrackingSettingsOpenTracking $open_tracking;

    public SendMailBodyTrackingSettingsSubscriptionTracking $subscription_tracking;
}
