<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyMailSettings extends DTO
{
    public SendMailBodyMailSettingsBypassBounceManagement $bypass_bounce_management;

    public SendMailBodyMailSettingsBypassListManagement $bypass_list_management;

    public SendMailBodyMailSettingsBypassSpamManagement $bypass_spam_management;

    public SendMailBodyMailSettingsBypassUnsubscribeManagement $bypass_unsubscribe_management;

    public SendMailBodyMailSettingsFooter $footer;

    public SendMailBodyMailSettingsSandboxMode $sandbox_mode;
}
