# SendGrid SDK for PHP: operations

[All 391 operations](#operation-index) are available under `SendGridSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`From`](../src/DTOs/Sender/From.php) in this SDK.

```php
use \SendGridSDK\DTOs\Sender\From;
```

## Enum example

For [`ContactExport`](../src/DTOs/ContactExport.php), check that `status` is set before comparing it with [`McContactsStatus`](../src/Enums/McContactsStatus.php). This example uses the wire value `failure`.

```php
use \SendGridSDK\Enums\McContactsStatus;

$matches = isset($record->status) && $record->status === McContactsStatus::Failure;
```

## Operation index

| Operation | HTTP | Path | Method under `SendGridSDK\Api` |
| --- | --- | --- | --- |
| Retrieve all recent access attempts | GET | `/v3/access_settings/activity` | [`V3\AccessSettings\ActivityApi::get()`](../src/Api/V3/AccessSettings/ActivityApi.php#L17) |
| Remove one or more IPs from the allow list | DELETE | `/v3/access_settings/whitelist` | [`V3\AccessSettings\WhitelistApi::delete()`](../src/Api/V3/AccessSettings/WhitelistApi.php#L21) |
| Retrieve a list of currently allowed IPs | GET | `/v3/access_settings/whitelist` | [`V3\AccessSettings\WhitelistApi::get()`](../src/Api/V3/AccessSettings/WhitelistApi.php#L43) |
| Add one or more IPs to the allow list | POST | `/v3/access_settings/whitelist` | [`V3\AccessSettings\WhitelistApi::post()`](../src/Api/V3/AccessSettings/WhitelistApi.php#L64) |
| Remove a specific IP from the allowed list | DELETE | `/v3/access_settings/whitelist/{rule_id}` | [`V3\AccessSettings\WhitelistApi::deleteByRuleId()`](../src/Api/V3/AccessSettings/WhitelistApi.php#L88) |
| Retrieve a specific allowed IP | GET | `/v3/access_settings/whitelist/{rule_id}` | [`V3\AccessSettings\WhitelistApi::getByRuleId()`](../src/Api/V3/AccessSettings/WhitelistApi.php#L109) |
| Retrieve all alerts | GET | `/v3/alerts` | [`V3\AlertsApi::get()`](../src/Api/V3/AlertsApi.php#L23) |
| Create a new Alert | POST | `/v3/alerts` | [`V3\AlertsApi::post()`](../src/Api/V3/AlertsApi.php#L42) |
| Delete an alert | DELETE | `/v3/alerts/{alert_id}` | [`V3\AlertsApi::deleteByAlertId()`](../src/Api/V3/AlertsApi.php#L66) |
| Retrieve a specific alert | GET | `/v3/alerts/{alert_id}` | [`V3\AlertsApi::getByAlertId()`](../src/Api/V3/AlertsApi.php#L87) |
| Update an alert | PATCH | `/v3/alerts/{alert_id}` | [`V3\AlertsApi::patchByAlertId()`](../src/Api/V3/AlertsApi.php#L108) |
| Retrieve all API Keys belonging to the authenticated user | GET | `/v3/api_keys` | [`V3\ApiKeysApi::get()`](../src/Api/V3/ApiKeysApi.php#L28) |
| Create API keys | POST | `/v3/api_keys` | [`V3\ApiKeysApi::post()`](../src/Api/V3/ApiKeysApi.php#L51) |
| Delete API keys | DELETE | `/v3/api_keys/{api_key_id}` | [`V3\ApiKeysApi::deleteByApiKeyId()`](../src/Api/V3/ApiKeysApi.php#L75) |
| Retrieve an existing API Key | GET | `/v3/api_keys/{api_key_id}` | [`V3\ApiKeysApi::getByApiKeyId()`](../src/Api/V3/ApiKeysApi.php#L96) |
| Update API key name | PATCH | `/v3/api_keys/{api_key_id}` | [`V3\ApiKeysApi::patchByApiKeyId()`](../src/Api/V3/ApiKeysApi.php#L119) |
| Update API key name and scopes | PUT | `/v3/api_keys/{api_key_id}` | [`V3\ApiKeysApi::putByApiKeyId()`](../src/Api/V3/ApiKeysApi.php#L145) |
| Retrieve all suppression groups associated with the user. | GET | `/v3/asm/groups` | [`V3\Asm\GroupsApi::get()`](../src/Api/V3/Asm/GroupsApi.php#L22) |
| Create a new suppression group | POST | `/v3/asm/groups` | [`V3\Asm\GroupsApi::post()`](../src/Api/V3/Asm/GroupsApi.php#L43) |
| Delete a Suppression Group | DELETE | `/v3/asm/groups/{group_id}` | [`V3\Asm\GroupsApi::deleteByGroupId()`](../src/Api/V3/Asm/GroupsApi.php#L65) |
| Get information on a single suppression group. | GET | `/v3/asm/groups/{group_id}` | [`V3\Asm\GroupsApi::getByGroupId()`](../src/Api/V3/Asm/GroupsApi.php#L86) |
| Update a suppression group. | PATCH | `/v3/asm/groups/{group_id}` | [`V3\Asm\GroupsApi::patchByGroupId()`](../src/Api/V3/Asm/GroupsApi.php#L107) |
| Retrieve all suppressions for a suppression group | GET | `/v3/asm/groups/{group_id}/suppressions` | [`V3\Asm\Groups\ByGroupId\SuppressionsApi::getByGroupId()`](../src/Api/V3/Asm/Groups/ByGroupId/SuppressionsApi.php#L20) |
| Add suppressions to a suppression group | POST | `/v3/asm/groups/{group_id}/suppressions` | [`V3\Asm\Groups\ByGroupId\SuppressionsApi::postByGroupId()`](../src/Api/V3/Asm/Groups/ByGroupId/SuppressionsApi.php#L41) |
| Search for suppressions within a group | POST | `/v3/asm/groups/{group_id}/suppressions/search` | [`V3\Asm\Groups\ByGroupId\Suppressions\SearchApi::postByGroupId()`](../src/Api/V3/Asm/Groups/ByGroupId/Suppressions/SearchApi.php#L17) |
| Delete a suppression from a suppression group | DELETE | `/v3/asm/groups/{group_id}/suppressions/{email}` | [`V3\Asm\Groups\ByGroupId\SuppressionsApi::deleteByGroupIdAndEmail()`](../src/Api/V3/Asm/Groups/ByGroupId/SuppressionsApi.php#L65) |
| Retrieve all suppressions | GET | `/v3/asm/suppressions` | [`V3\Asm\SuppressionsApi::get()`](../src/Api/V3/Asm/SuppressionsApi.php#L18) |
| Add recipient addresses to the global suppression group. | POST | `/v3/asm/suppressions/global` | [`V3\Asm\Suppressions\GlobalModelApi::post()`](../src/Api/V3/Asm/Suppressions/GlobalModelApi.php#L19) |
| Delete a Global Suppression | DELETE | `/v3/asm/suppressions/global/{email}` | [`V3\Asm\Suppressions\GlobalModelApi::deleteByEmail()`](../src/Api/V3/Asm/Suppressions/GlobalModelApi.php#L41) |
| Retrieve a Global Suppression | GET | `/v3/asm/suppressions/global/{email}` | [`V3\Asm\Suppressions\GlobalModelApi::getByEmail()`](../src/Api/V3/Asm/Suppressions/GlobalModelApi.php#L62) |
| Retrieve all suppression groups for an email address | GET | `/v3/asm/suppressions/{email}` | [`V3\Asm\SuppressionsApi::getByEmail()`](../src/Api/V3/Asm/SuppressionsApi.php#L37) |
| Retrieve email statistics by browser. | GET | `/v3/browsers/stats` | [`V3\Browsers\StatsApi::get()`](../src/Api/V3/Browsers/StatsApi.php#L16) |
| Retrieve all Campaigns | GET | `/v3/campaigns` | [`V3\CampaignsApi::get()`](../src/Api/V3/CampaignsApi.php#L22) |
| Create a Campaign | POST | `/v3/campaigns` | [`V3\CampaignsApi::post()`](../src/Api/V3/CampaignsApi.php#L43) |
| Delete a Campaign | DELETE | `/v3/campaigns/{campaign_id}` | [`V3\CampaignsApi::deleteByCampaignId()`](../src/Api/V3/CampaignsApi.php#L67) |
| Retrieve a single campaign | GET | `/v3/campaigns/{campaign_id}` | [`V3\CampaignsApi::getByCampaignId()`](../src/Api/V3/CampaignsApi.php#L88) |
| Update a Campaign | PATCH | `/v3/campaigns/{campaign_id}` | [`V3\CampaignsApi::patchByCampaignId()`](../src/Api/V3/CampaignsApi.php#L111) |
| Unschedule a Scheduled Campaign | DELETE | `/v3/campaigns/{campaign_id}/schedules` | [`V3\Campaigns\ByCampaignId\SchedulesApi::deleteByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/SchedulesApi.php#L22) |
| View Scheduled Time of a Campaign | GET | `/v3/campaigns/{campaign_id}/schedules` | [`V3\Campaigns\ByCampaignId\SchedulesApi::getByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/SchedulesApi.php#L43) |
| Update a Scheduled Campaign | PATCH | `/v3/campaigns/{campaign_id}/schedules` | [`V3\Campaigns\ByCampaignId\SchedulesApi::patchByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/SchedulesApi.php#L66) |
| Schedule a Campaign | POST | `/v3/campaigns/{campaign_id}/schedules` | [`V3\Campaigns\ByCampaignId\SchedulesApi::postByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/SchedulesApi.php#L92) |
| Send a Campaign | POST | `/v3/campaigns/{campaign_id}/schedules/now` | [`V3\Campaigns\ByCampaignId\Schedules\NowApi::postByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/Schedules/NowApi.php#L17) |
| Send a Test Campaign | POST | `/v3/campaigns/{campaign_id}/schedules/test` | [`V3\Campaigns\ByCampaignId\Schedules\TestApi::postByCampaignId()`](../src/Api/V3/Campaigns/ByCampaignId/Schedules/TestApi.php#L18) |
| Retrieve all categories | GET | `/v3/categories` | [`V3\CategoriesApi::get()`](../src/Api/V3/CategoriesApi.php#L17) |
| Retrieve Email Statistics for Categories | GET | `/v3/categories/stats` | [`V3\Categories\StatsApi::get()`](../src/Api/V3/Categories/StatsApi.php#L16) |
| Retrieve sums of email stats for each category. | GET | `/v3/categories/stats/sums` | [`V3\Categories\Stats\SumsApi::get()`](../src/Api/V3/Categories/Stats/SumsApi.php#L16) |
| Retrieve email statistics by client type. | GET | `/v3/clients/stats` | [`V3\Clients\StatsApi::get()`](../src/Api/V3/Clients/StatsApi.php#L16) |
| Retrieve stats by a specific client type. | GET | `/v3/clients/{client_type}/stats` | [`V3\Clients\ByClientType\StatsApi::getByClientType()`](../src/Api/V3/Clients/ByClientType/StatsApi.php#L17) |
| Retrieve all custom fields | GET | `/v3/contactdb/custom_fields` | [`V3\Contactdb\CustomFieldsApi::get()`](../src/Api/V3/Contactdb/CustomFieldsApi.php#L19) |
| Create a Custom Field | POST | `/v3/contactdb/custom_fields` | [`V3\Contactdb\CustomFieldsApi::post()`](../src/Api/V3/Contactdb/CustomFieldsApi.php#L40) |
| Delete a Custom Field | DELETE | `/v3/contactdb/custom_fields/{custom_field_id}` | [`V3\Contactdb\CustomFieldsApi::deleteByCustomFieldId()`](../src/Api/V3/Contactdb/CustomFieldsApi.php#L64) |
| Retrieve a Custom Field | GET | `/v3/contactdb/custom_fields/{custom_field_id}` | [`V3\Contactdb\CustomFieldsApi::getByCustomFieldId()`](../src/Api/V3/Contactdb/CustomFieldsApi.php#L87) |
| Get All Existing Exports | GET | `/v3/contactdb/exports` | [`V3\Contactdb\ExportsApi::get()`](../src/Api/V3/Contactdb/ExportsApi.php#L21) |
| Export Recipients | POST | `/v3/contactdb/exports` | [`V3\Contactdb\ExportsApi::post()`](../src/Api/V3/Contactdb/ExportsApi.php#L40) |
| Export Recipients Status | GET | `/v3/contactdb/exports/{id}` | [`V3\Contactdb\ExportsApi::getById()`](../src/Api/V3/Contactdb/ExportsApi.php#L62) |
| Delete Multiple lists | DELETE | `/v3/contactdb/lists` | [`V3\Contactdb\ListsApi::delete()`](../src/Api/V3/Contactdb/ListsApi.php#L25) |
| Retrieve all lists | GET | `/v3/contactdb/lists` | [`V3\Contactdb\ListsApi::get()`](../src/Api/V3/Contactdb/ListsApi.php#L47) |
| Create a List | POST | `/v3/contactdb/lists` | [`V3\Contactdb\ListsApi::post()`](../src/Api/V3/Contactdb/ListsApi.php#L66) |
| Delete a List | DELETE | `/v3/contactdb/lists/{list_id}` | [`V3\Contactdb\ListsApi::deleteByListId()`](../src/Api/V3/Contactdb/ListsApi.php#L90) |
| Retrieve a single list | GET | `/v3/contactdb/lists/{list_id}` | [`V3\Contactdb\ListsApi::getByListId()`](../src/Api/V3/Contactdb/ListsApi.php#L113) |
| Update a List | PATCH | `/v3/contactdb/lists/{list_id}` | [`V3\Contactdb\ListsApi::patchByListId()`](../src/Api/V3/Contactdb/ListsApi.php#L136) |
| Retrieve all recipients on a List | GET | `/v3/contactdb/lists/{list_id}/recipients` | [`V3\Contactdb\Lists\ByListId\RecipientsApi::getByListId()`](../src/Api/V3/Contactdb/Lists/ByListId/RecipientsApi.php#L22) |
| Add Multiple Recipients to a List | POST | `/v3/contactdb/lists/{list_id}/recipients` | [`V3\Contactdb\Lists\ByListId\RecipientsApi::postByListId()`](../src/Api/V3/Contactdb/Lists/ByListId/RecipientsApi.php#L47) |
| Delete a Single Recipient from a Single List | DELETE | `/v3/contactdb/lists/{list_id}/recipients/{recipient_id}` | [`V3\Contactdb\Lists\ByListId\RecipientsApi::deleteByListIdAndRecipientId()`](../src/Api/V3/Contactdb/Lists/ByListId/RecipientsApi.php#L71) |
| Add a Single Recipient to a List | POST | `/v3/contactdb/lists/{list_id}/recipients/{recipient_id}` | [`V3\Contactdb\Lists\ByListId\RecipientsApi::postByListIdAndRecipientId()`](../src/Api/V3/Contactdb/Lists/ByListId/RecipientsApi.php#L92) |
| Delete Recipients | DELETE | `/v3/contactdb/recipients` | [`V3\Contactdb\RecipientsApi::delete()`](../src/Api/V3/Contactdb/RecipientsApi.php#L24) |
| Retrieve recipients | GET | `/v3/contactdb/recipients` | [`V3\Contactdb\RecipientsApi::get()`](../src/Api/V3/Contactdb/RecipientsApi.php#L48) |
| Update Recipient | PATCH | `/v3/contactdb/recipients` | [`V3\Contactdb\RecipientsApi::patch()`](../src/Api/V3/Contactdb/RecipientsApi.php#L71) |
| Add recipients | POST | `/v3/contactdb/recipients` | [`V3\Contactdb\RecipientsApi::post()`](../src/Api/V3/Contactdb/RecipientsApi.php#L95) |
| Retrieve the count of billable recipients | GET | `/v3/contactdb/recipients/billable_count` | [`V3\Contactdb\Recipients\BillableCountApi::get()`](../src/Api/V3/Contactdb/Recipients/BillableCountApi.php#L15) |
| Retrieve a Count of Recipients | GET | `/v3/contactdb/recipients/count` | [`V3\Contactdb\Recipients\CountApi::get()`](../src/Api/V3/Contactdb/Recipients/CountApi.php#L15) |
| Search recipients | GET | `/v3/contactdb/recipients/search` | [`V3\Contactdb\Recipients\SearchApi::get()`](../src/Api/V3/Contactdb/Recipients/SearchApi.php#L19) |
| Search recipients | POST | `/v3/contactdb/recipients/search` | [`V3\Contactdb\Recipients\SearchApi::post()`](../src/Api/V3/Contactdb/Recipients/SearchApi.php#L42) |
| Delete a Recipient | DELETE | `/v3/contactdb/recipients/{recipient_id}` | [`V3\Contactdb\RecipientsApi::deleteByRecipientId()`](../src/Api/V3/Contactdb/RecipientsApi.php#L119) |
| Retrieve a single recipient | GET | `/v3/contactdb/recipients/{recipient_id}` | [`V3\Contactdb\RecipientsApi::getByRecipientId()`](../src/Api/V3/Contactdb/RecipientsApi.php#L140) |
| Retrieve the lists that a recipient is on | GET | `/v3/contactdb/recipients/{recipient_id}/lists` | [`V3\Contactdb\Recipients\ByRecipientId\ListsApi::getByRecipientId()`](../src/Api/V3/Contactdb/Recipients/ByRecipientId/ListsApi.php#L17) |
| Retrieve reserved fields | GET | `/v3/contactdb/reserved_fields` | [`V3\Contactdb\ReservedFieldsApi::get()`](../src/Api/V3/Contactdb/ReservedFieldsApi.php#L16) |
| Retrieve all segments | GET | `/v3/contactdb/segments` | [`V3\Contactdb\SegmentsApi::get()`](../src/Api/V3/Contactdb/SegmentsApi.php#L22) |
| Create a Segment | POST | `/v3/contactdb/segments` | [`V3\Contactdb\SegmentsApi::post()`](../src/Api/V3/Contactdb/SegmentsApi.php#L43) |
| Delete a segment | DELETE | `/v3/contactdb/segments/{segment_id}` | [`V3\Contactdb\SegmentsApi::deleteBySegmentId()`](../src/Api/V3/Contactdb/SegmentsApi.php#L67) |
| Retrieve a segment | GET | `/v3/contactdb/segments/{segment_id}` | [`V3\Contactdb\SegmentsApi::getBySegmentId()`](../src/Api/V3/Contactdb/SegmentsApi.php#L90) |
| Update a segment | PATCH | `/v3/contactdb/segments/{segment_id}` | [`V3\Contactdb\SegmentsApi::patchBySegmentId()`](../src/Api/V3/Contactdb/SegmentsApi.php#L113) |
| Retrieve recipients on a segment | GET | `/v3/contactdb/segments/{segment_id}/recipients` | [`V3\Contactdb\Segments\BySegmentId\RecipientsApi::getBySegmentId()`](../src/Api/V3/Contactdb/Segments/BySegmentId/RecipientsApi.php#L19) |
| Get Recipient Upload Status | GET | `/v3/contactdb/status` | [`V3\Contactdb\StatusApi::get()`](../src/Api/V3/Contactdb/StatusApi.php#L15) |
| List Designs | GET | `/v3/designs` | [`V3\DesignsApi::get()`](../src/Api/V3/DesignsApi.php#L18) |
| Create Design | POST | `/v3/designs` | [`V3\DesignsApi::post()`](../src/Api/V3/DesignsApi.php#L37) |
| List SendGrid Pre-built Designs | GET | `/v3/designs/pre-builts` | [`V3\Designs\PreBuiltsApi::get()`](../src/Api/V3/Designs/PreBuiltsApi.php#L17) |
| Get SendGrid Pre-built Design | GET | `/v3/designs/pre-builts/{id}` | [`V3\Designs\PreBuiltsApi::getById()`](../src/Api/V3/Designs/PreBuiltsApi.php#L36) |
| Duplicate SendGrid Pre-built Design | POST | `/v3/designs/pre-builts/{id}` | [`V3\Designs\PreBuiltsApi::postById()`](../src/Api/V3/Designs/PreBuiltsApi.php#L57) |
| Delete Design | DELETE | `/v3/designs/{id}` | [`V3\DesignsApi::deleteById()`](../src/Api/V3/DesignsApi.php#L59) |
| Get Design | GET | `/v3/designs/{id}` | [`V3\DesignsApi::getById()`](../src/Api/V3/DesignsApi.php#L78) |
| Update Design | PATCH | `/v3/designs/{id}` | [`V3\DesignsApi::patchById()`](../src/Api/V3/DesignsApi.php#L99) |
| Duplicate Design | POST | `/v3/designs/{id}` | [`V3\DesignsApi::postById()`](../src/Api/V3/DesignsApi.php#L123) |
| Retrieve email statistics by device type. | GET | `/v3/devices/stats` | [`V3\Devices\StatsApi::get()`](../src/Api/V3/Devices/StatsApi.php#L16) |
| Get Engagement Quality Scores | GET | `/v3/engagementquality/scores` | [`V3\Engagementquality\ScoresApi::get()`](../src/Api/V3/Engagementquality/ScoresApi.php#L15) |
| Get Subusers' Engagement Quality Scores | GET | `/v3/engagementquality/subusers/scores` | [`V3\Engagementquality\Subusers\ScoresApi::get()`](../src/Api/V3/Engagementquality/Subusers/ScoresApi.php#L15) |
| Retrieve email statistics by country and state/province. | GET | `/v3/geo/stats` | [`V3\Geo\StatsApi::get()`](../src/Api/V3/Geo/StatsApi.php#L16) |
| Retrieve all IP addresses | GET | `/v3/ips` | [`V3\IpsApi::get()`](../src/Api/V3/IpsApi.php#L20) |
| Add IPs | POST | `/v3/ips` | [`V3\IpsApi::post()`](../src/Api/V3/IpsApi.php#L39) |
| Retrieve all assigned IPs | GET | `/v3/ips/assigned` | [`V3\Ips\AssignedApi::get()`](../src/Api/V3/Ips/AssignedApi.php#L14) |
| Retrieve all IP pools | GET | `/v3/ips/pools` | [`V3\Ips\PoolsApi::get()`](../src/Api/V3/Ips/PoolsApi.php#L21) |
| Create an IP pool | POST | `/v3/ips/pools` | [`V3\Ips\PoolsApi::post()`](../src/Api/V3/Ips/PoolsApi.php#L38) |
| Delete an IP pool | DELETE | `/v3/ips/pools/{pool_name}` | [`V3\Ips\PoolsApi::deleteByPoolName()`](../src/Api/V3/Ips/PoolsApi.php#L58) |
| Retrieve all the IPs in a specified pool | GET | `/v3/ips/pools/{pool_name}` | [`V3\Ips\PoolsApi::getByPoolName()`](../src/Api/V3/Ips/PoolsApi.php#L77) |
| Rename an IP pool | PUT | `/v3/ips/pools/{pool_name}` | [`V3\Ips\PoolsApi::putByPoolName()`](../src/Api/V3/Ips/PoolsApi.php#L98) |
| Add an IP address to a pool | POST | `/v3/ips/pools/{pool_name}/ips` | [`V3\Ips\Pools\ByPoolName\IpsApi::postByPoolName()`](../src/Api/V3/Ips/Pools/ByPoolName/IpsApi.php#L18) |
| Remove an IP address from a pool | DELETE | `/v3/ips/pools/{pool_name}/ips/{ip}` | [`V3\Ips\Pools\ByPoolName\IpsApi::deleteByPoolNameAndIp()`](../src/Api/V3/Ips/Pools/ByPoolName/IpsApi.php#L42) |
| Get remaining IPs count | GET | `/v3/ips/remaining` | [`V3\Ips\RemainingApi::get()`](../src/Api/V3/Ips/RemainingApi.php#L14) |
| Retrieve all IPs currently in warmup | GET | `/v3/ips/warmup` | [`V3\Ips\WarmupApi::get()`](../src/Api/V3/Ips/WarmupApi.php#L19) |
| Start warming up an IP address | POST | `/v3/ips/warmup` | [`V3\Ips\WarmupApi::post()`](../src/Api/V3/Ips/WarmupApi.php#L36) |
| Stop warming up an IP address | DELETE | `/v3/ips/warmup/{ip_address}` | [`V3\Ips\WarmupApi::deleteByIpAddress()`](../src/Api/V3/Ips/WarmupApi.php#L58) |
| Retrieve the warmup status for a specific IP address | GET | `/v3/ips/warmup/{ip_address}` | [`V3\Ips\WarmupApi::getByIpAddress()`](../src/Api/V3/Ips/WarmupApi.php#L77) |
| Retrieve all IP pools an IP address belongs to | GET | `/v3/ips/{ip_address}` | [`V3\IpsApi::getByIpAddress()`](../src/Api/V3/IpsApi.php#L61) |
| Search all messages using the provided query filters. | POST | `/v3/logs` | [`V3\LogsApi::post()`](../src/Api/V3/LogsApi.php#L18) |
| Get all details for the specified message ID. | GET | `/v3/logs/{sg_message_id}` | [`V3\LogsApi::getBySgMessageId()`](../src/Api/V3/LogsApi.php#L40) |
| Create a batch ID. | POST | `/v3/mail/batch` | [`V3\Mail\BatchApi::post()`](../src/Api/V3/Mail/BatchApi.php#L17) |
| Validate a batch ID. | GET | `/v3/mail/batch/{batch_id}` | [`V3\Mail\BatchApi::getByBatchId()`](../src/Api/V3/Mail/BatchApi.php#L38) |
| Send Email with Twilio SendGrid. | POST | `/v3/mail/send` | [`V3\Mail\SendApi::post()`](../src/Api/V3/Mail/SendApi.php#L15) |
| Retrieve all mail settings | GET | `/v3/mail_settings` | [`V3\MailSettingsApi::get()`](../src/Api/V3/MailSettingsApi.php#L18) |
| Retrieve address whitelist mail settings | GET | `/v3/mail_settings/address_whitelist` | [`V3\MailSettings\AddressWhitelistApi::get()`](../src/Api/V3/MailSettings/AddressWhitelistApi.php#L23) |
| Update address whitelist mail settings | PATCH | `/v3/mail_settings/address_whitelist` | [`V3\MailSettings\AddressWhitelistApi::patch()`](../src/Api/V3/MailSettings/AddressWhitelistApi.php#L44) |
| Retrieve Bounce Purge Mail Settings | GET | `/v3/mail_settings/bounce_purge` | [`V3\MailSettings\BouncePurgeApi::get()`](../src/Api/V3/MailSettings/BouncePurgeApi.php#L20) |
| Update Bounce Purge Mail Settings | PATCH | `/v3/mail_settings/bounce_purge` | [`V3\MailSettings\BouncePurgeApi::patch()`](../src/Api/V3/MailSettings/BouncePurgeApi.php#L41) |
| Retrieve footer mail settings | GET | `/v3/mail_settings/footer` | [`V3\MailSettings\FooterApi::get()`](../src/Api/V3/MailSettings/FooterApi.php#L20) |
| Update footer mail settings | PATCH | `/v3/mail_settings/footer` | [`V3\MailSettings\FooterApi::patch()`](../src/Api/V3/MailSettings/FooterApi.php#L41) |
| Retrieve forward bounce mail settings | GET | `/v3/mail_settings/forward_bounce` | [`V3\MailSettings\ForwardBounceApi::get()`](../src/Api/V3/MailSettings/ForwardBounceApi.php#L22) |
| Update forward bounce mail settings | PATCH | `/v3/mail_settings/forward_bounce` | [`V3\MailSettings\ForwardBounceApi::patch()`](../src/Api/V3/MailSettings/ForwardBounceApi.php#L43) |
| Retrieve forward spam mail settings | GET | `/v3/mail_settings/forward_spam` | [`V3\MailSettings\ForwardSpamApi::get()`](../src/Api/V3/MailSettings/ForwardSpamApi.php#L20) |
| Update forward spam mail settings | PATCH | `/v3/mail_settings/forward_spam` | [`V3\MailSettings\ForwardSpamApi::patch()`](../src/Api/V3/MailSettings/ForwardSpamApi.php#L41) |
| Retrieve legacy template mail settings | GET | `/v3/mail_settings/template` | [`V3\MailSettings\TemplateApi::get()`](../src/Api/V3/MailSettings/TemplateApi.php#L21) |
| Update template mail settings | PATCH | `/v3/mail_settings/template` | [`V3\MailSettings\TemplateApi::patch()`](../src/Api/V3/MailSettings/TemplateApi.php#L42) |
| Retrieve email statistics by mailbox provider. | GET | `/v3/mailbox_providers/stats` | [`V3\MailboxProviders\StatsApi::get()`](../src/Api/V3/MailboxProviders/StatsApi.php#L16) |
| Delete Contacts | DELETE | `/v3/marketing/contacts` | [`V3\Marketing\ContactsApi::delete()`](../src/Api/V3/Marketing/ContactsApi.php#L26) |
| Get Sample Contacts | GET | `/v3/marketing/contacts` | [`V3\Marketing\ContactsApi::get()`](../src/Api/V3/Marketing/ContactsApi.php#L47) |
| Add or Update a Contact | PUT | `/v3/marketing/contacts` | [`V3\Marketing\ContactsApi::put()`](../src/Api/V3/Marketing/ContactsApi.php#L66) |
| Get Batched Contacts by IDs | POST | `/v3/marketing/contacts/batch` | [`V3\Marketing\Contacts\BatchApi::post()`](../src/Api/V3/Marketing/Contacts/BatchApi.php#L17) |
| Get Total Contact Count | GET | `/v3/marketing/contacts/count` | [`V3\Marketing\Contacts\CountApi::get()`](../src/Api/V3/Marketing/Contacts/CountApi.php#L15) |
| Get All Existing Exports | GET | `/v3/marketing/contacts/exports` | [`V3\Marketing\Contacts\ExportsApi::get()`](../src/Api/V3/Marketing/Contacts/ExportsApi.php#L23) |
| Export Contacts | POST | `/v3/marketing/contacts/exports` | [`V3\Marketing\Contacts\ExportsApi::post()`](../src/Api/V3/Marketing/Contacts/ExportsApi.php#L42) |
| Export Contacts Status | GET | `/v3/marketing/contacts/exports/{id}` | [`V3\Marketing\Contacts\ExportsApi::getById()`](../src/Api/V3/Marketing/Contacts/ExportsApi.php#L64) |
| Import Contacts | PUT | `/v3/marketing/contacts/imports` | [`V3\Marketing\Contacts\ImportsApi::put()`](../src/Api/V3/Marketing/Contacts/ImportsApi.php#L20) |
| Import Contacts Status | GET | `/v3/marketing/contacts/imports/{id}` | [`V3\Marketing\Contacts\ImportsApi::getById()`](../src/Api/V3/Marketing/Contacts/ImportsApi.php#L42) |
| Search Contacts | POST | `/v3/marketing/contacts/search` | [`V3\Marketing\Contacts\SearchApi::post()`](../src/Api/V3/Marketing/Contacts/SearchApi.php#L16) |
| Get Contacts by Emails | POST | `/v3/marketing/contacts/search/emails` | [`V3\Marketing\Contacts\Search\EmailsApi::post()`](../src/Api/V3/Marketing/Contacts/Search/EmailsApi.php#L16) |
| Get Contacts by Identifiers | POST | `/v3/marketing/contacts/search/identifiers/{identifier_type}` | [`V3\Marketing\Contacts\Search\IdentifiersApi::postByIdentifierType()`](../src/Api/V3/Marketing/Contacts/Search/IdentifiersApi.php#L17) |
| Delete a Contact Identifier | DELETE | `/v3/marketing/contacts/{contact_id}/identifiers` | [`V3\Marketing\Contacts\ByContactId\IdentifiersApi::deleteByContactId()`](../src/Api/V3/Marketing/Contacts/ByContactId/IdentifiersApi.php#L17) |
| Get a Contact by ID | GET | `/v3/marketing/contacts/{id}` | [`V3\Marketing\ContactsApi::getById()`](../src/Api/V3/Marketing/ContactsApi.php#L88) |
| Get All Field Definitions | GET | `/v3/marketing/field_definitions` | [`V3\Marketing\FieldDefinitionsApi::get()`](../src/Api/V3/Marketing/FieldDefinitionsApi.php#L22) |
| Create Custom Field Definition | POST | `/v3/marketing/field_definitions` | [`V3\Marketing\FieldDefinitionsApi::post()`](../src/Api/V3/Marketing/FieldDefinitionsApi.php#L39) |
| Delete Custom Field Definition | DELETE | `/v3/marketing/field_definitions/{custom_field_id}` | [`V3\Marketing\FieldDefinitionsApi::deleteByCustomFieldId()`](../src/Api/V3/Marketing/FieldDefinitionsApi.php#L61) |
| Update Custom Field Definition | PATCH | `/v3/marketing/field_definitions/{custom_field_id}` | [`V3\Marketing\FieldDefinitionsApi::patchByCustomFieldId()`](../src/Api/V3/Marketing/FieldDefinitionsApi.php#L80) |
| DeleteBulkIntegration | DELETE | `/v3/marketing/integrations` | [`V3\Marketing\IntegrationsApi::delete()`](../src/Api/V3/Marketing/IntegrationsApi.php#L30) |
| ListIntegration | GET | `/v3/marketing/integrations` | [`V3\Marketing\IntegrationsApi::get()`](../src/Api/V3/Marketing/IntegrationsApi.php#L49) |
| CreateIntegration | POST | `/v3/marketing/integrations` | [`V3\Marketing\IntegrationsApi::post()`](../src/Api/V3/Marketing/IntegrationsApi.php#L68) |
| GetIntegration | GET | `/v3/marketing/integrations/{id}` | [`V3\Marketing\IntegrationsApi::getById()`](../src/Api/V3/Marketing/IntegrationsApi.php#L90) |
| UpdateIntegration | PATCH | `/v3/marketing/integrations/{id}` | [`V3\Marketing\IntegrationsApi::patchById()`](../src/Api/V3/Marketing/IntegrationsApi.php#L111) |
| Get All Lists | GET | `/v3/marketing/lists` | [`V3\Marketing\ListsApi::get()`](../src/Api/V3/Marketing/ListsApi.php#L26) |
| Create List | POST | `/v3/marketing/lists` | [`V3\Marketing\ListsApi::post()`](../src/Api/V3/Marketing/ListsApi.php#L45) |
| Delete a list | DELETE | `/v3/marketing/lists/{id}` | [`V3\Marketing\ListsApi::deleteById()`](../src/Api/V3/Marketing/ListsApi.php#L67) |
| Get a List by ID | GET | `/v3/marketing/lists/{id}` | [`V3\Marketing\ListsApi::getById()`](../src/Api/V3/Marketing/ListsApi.php#L90) |
| Update List | PATCH | `/v3/marketing/lists/{id}` | [`V3\Marketing\ListsApi::patchById()`](../src/Api/V3/Marketing/ListsApi.php#L113) |
| Remove Contacts from a List | DELETE | `/v3/marketing/lists/{id}/contacts` | [`V3\Marketing\Lists\ById\ContactsApi::deleteById()`](../src/Api/V3/Marketing/Lists/ById/ContactsApi.php#L17) |
| Get List Contact Count | GET | `/v3/marketing/lists/{id}/contacts/count` | [`V3\Marketing\Lists\ById\Contacts\CountApi::getById()`](../src/Api/V3/Marketing/Lists/ById/Contacts/CountApi.php#L16) |
| Get List of Segments | GET | `/v3/marketing/segments` | [`V3\Marketing\SegmentsApi::get()`](../src/Api/V3/Marketing/SegmentsApi.php#L23) |
| Get List of Segments | GET | `/v3/marketing/segments/2.0` | [`V3\Marketing\Segments\N20Api::get()`](../src/Api/V3/Marketing/Segments/N20Api.php#L19) |
| Create Segment | POST | `/v3/marketing/segments/2.0` | [`V3\Marketing\Segments\N20Api::post()`](../src/Api/V3/Marketing/Segments/N20Api.php#L40) |
| Manually refresh a segment | POST | `/v3/marketing/segments/2.0/refresh/{segment_id}` | [`V3\Marketing\Segments\N20\RefreshApi::postBySegmentId()`](../src/Api/V3/Marketing/Segments/N20/RefreshApi.php#L15) |
| Delete segment | DELETE | `/v3/marketing/segments/2.0/{segment_id}` | [`V3\Marketing\Segments\N20Api::deleteBySegmentId()`](../src/Api/V3/Marketing/Segments/N20Api.php#L62) |
| Get Segment by ID | GET | `/v3/marketing/segments/2.0/{segment_id}` | [`V3\Marketing\Segments\N20Api::getBySegmentId()`](../src/Api/V3/Marketing/Segments/N20Api.php#L81) |
| Update Segment | PATCH | `/v3/marketing/segments/2.0/{segment_id}` | [`V3\Marketing\Segments\N20Api::patchBySegmentId()`](../src/Api/V3/Marketing/Segments/N20Api.php#L104) |
| Delete Segment | DELETE | `/v3/marketing/segments/{segment_id}` | [`V3\Marketing\SegmentsApi::deleteBySegmentId()`](../src/Api/V3/Marketing/SegmentsApi.php#L44) |
| Get Segment by ID | GET | `/v3/marketing/segments/{segment_id}` | [`V3\Marketing\SegmentsApi::getBySegmentId()`](../src/Api/V3/Marketing/SegmentsApi.php#L65) |
| Get a list of all Senders | GET | `/v3/marketing/senders` | [`V3\Marketing\SendersApi::get()`](../src/Api/V3/Marketing/SendersApi.php#L20) |
| Create a Sender | POST | `/v3/marketing/senders` | [`V3\Marketing\SendersApi::post()`](../src/Api/V3/Marketing/SendersApi.php#L41) |
| Delete a Sender | DELETE | `/v3/marketing/senders/{id}` | [`V3\Marketing\SendersApi::deleteById()`](../src/Api/V3/Marketing/SendersApi.php#L65) |
| Get a specific Sender | GET | `/v3/marketing/senders/{id}` | [`V3\Marketing\SendersApi::getById()`](../src/Api/V3/Marketing/SendersApi.php#L86) |
| Update a Sender | PATCH | `/v3/marketing/senders/{id}` | [`V3\Marketing\SendersApi::patchById()`](../src/Api/V3/Marketing/SendersApi.php#L109) |
| Resend a Sender verification | POST | `/v3/marketing/senders/{id}/resend_verification` | [`V3\Marketing\Senders\ById\ResendVerificationApi::postById()`](../src/Api/V3/Marketing/Senders/ById/ResendVerificationApi.php#L15) |
| Bulk Delete Single Sends | DELETE | `/v3/marketing/singlesends` | [`V3\Marketing\SinglesendsApi::delete()`](../src/Api/V3/Marketing/SinglesendsApi.php#L32) |
| Get All Single Sends | GET | `/v3/marketing/singlesends` | [`V3\Marketing\SinglesendsApi::get()`](../src/Api/V3/Marketing/SinglesendsApi.php#L51) |
| Create Single Send | POST | `/v3/marketing/singlesends` | [`V3\Marketing\SinglesendsApi::post()`](../src/Api/V3/Marketing/SinglesendsApi.php#L72) |
| Get All Categories | GET | `/v3/marketing/singlesends/categories` | [`V3\Marketing\Singlesends\CategoriesApi::get()`](../src/Api/V3/Marketing/Singlesends/CategoriesApi.php#L14) |
| Get Single Sends Search | POST | `/v3/marketing/singlesends/search` | [`V3\Marketing\Singlesends\SearchApi::post()`](../src/Api/V3/Marketing/Singlesends/SearchApi.php#L16) |
| Delete Single Send by ID | DELETE | `/v3/marketing/singlesends/{id}` | [`V3\Marketing\SinglesendsApi::deleteById()`](../src/Api/V3/Marketing/SinglesendsApi.php#L94) |
| Get Single Send by ID | GET | `/v3/marketing/singlesends/{id}` | [`V3\Marketing\SinglesendsApi::getById()`](../src/Api/V3/Marketing/SinglesendsApi.php#L113) |
| Update Single Send | PATCH | `/v3/marketing/singlesends/{id}` | [`V3\Marketing\SinglesendsApi::patchById()`](../src/Api/V3/Marketing/SinglesendsApi.php#L134) |
| Duplicate Single Send | POST | `/v3/marketing/singlesends/{id}` | [`V3\Marketing\SinglesendsApi::postById()`](../src/Api/V3/Marketing/SinglesendsApi.php#L158) |
| Delete Single Send Schedule | DELETE | `/v3/marketing/singlesends/{id}/schedule` | [`V3\Marketing\Singlesends\ById\ScheduleApi::deleteById()`](../src/Api/V3/Marketing/Singlesends/ById/ScheduleApi.php#L20) |
| Schedule Single Send | PUT | `/v3/marketing/singlesends/{id}/schedule` | [`V3\Marketing\Singlesends\ById\ScheduleApi::putById()`](../src/Api/V3/Marketing/Singlesends/ById/ScheduleApi.php#L41) |
| Get All Automation Stats | GET | `/v3/marketing/stats/automations` | [`V3\Marketing\Stats\AutomationsApi::get()`](../src/Api/V3/Marketing/Stats/AutomationsApi.php#L17) |
| Export Single Send Stats | GET | `/v3/marketing/stats/automations/export` | [`V3\Marketing\Stats\Automations\ExportApi::get()`](../src/Api/V3/Marketing/Stats/Automations/ExportApi.php#L14) |
| Get Automation Stats by ID | GET | `/v3/marketing/stats/automations/{id}` | [`V3\Marketing\Stats\AutomationsApi::getById()`](../src/Api/V3/Marketing/Stats/AutomationsApi.php#L38) |
| Get Automation Click Tracking Stats by ID | GET | `/v3/marketing/stats/automations/{id}/links` | [`V3\Marketing\Stats\Automations\ById\LinksApi::getById()`](../src/Api/V3/Marketing/Stats/Automations/ById/LinksApi.php#L16) |
| Get All Single Sends Stats | GET | `/v3/marketing/stats/singlesends` | [`V3\Marketing\Stats\SinglesendsApi::get()`](../src/Api/V3/Marketing/Stats/SinglesendsApi.php#L17) |
| Export Single Send Stats | GET | `/v3/marketing/stats/singlesends/export` | [`V3\Marketing\Stats\Singlesends\ExportApi::get()`](../src/Api/V3/Marketing/Stats/Singlesends/ExportApi.php#L14) |
| Get Single Send Stats by ID | GET | `/v3/marketing/stats/singlesends/{id}` | [`V3\Marketing\Stats\SinglesendsApi::getById()`](../src/Api/V3/Marketing/Stats/SinglesendsApi.php#L38) |
| Get Single Send Click Tracking Stats by ID | GET | `/v3/marketing/stats/singlesends/{id}/links` | [`V3\Marketing\Stats\Singlesends\ById\LinksApi::getById()`](../src/Api/V3/Marketing/Stats/Singlesends/ById/LinksApi.php#L17) |
| Send a Test Marketing Email | POST | `/v3/marketing/test/send_email` | [`V3\Marketing\Test\SendEmailApi::post()`](../src/Api/V3/Marketing/Test/SendEmailApi.php#L16) |
| Filter all messages | GET | `/v3/messages` | [`V3\MessagesApi::get()`](../src/Api/V3/MessagesApi.php#L19) |
| Request CSV | POST | `/v3/messages/download` | [`V3\Messages\DownloadApi::post()`](../src/Api/V3/Messages/DownloadApi.php#L17) |
| Download CSV | GET | `/v3/messages/download/{download_uuid}` | [`V3\Messages\DownloadApi::getByDownloadUuid()`](../src/Api/V3/Messages/DownloadApi.php#L38) |
| Filter messages by message ID | GET | `/v3/messages/{msg_id}` | [`V3\MessagesApi::getByMsgId()`](../src/Api/V3/MessagesApi.php#L40) |
| Returns a list of all partner settings. | GET | `/v3/partner_settings` | [`V3\PartnerSettingsApi::get()`](../src/Api/V3/PartnerSettingsApi.php#L16) |
| Get all accounts | GET | `/v3/partners/accounts` | [`V3\Partners\AccountsApi::get()`](../src/Api/V3/Partners/AccountsApi.php#L30) |
| Create an account | POST | `/v3/partners/accounts` | [`V3\Partners\AccountsApi::post()`](../src/Api/V3/Partners/AccountsApi.php#L51) |
| Delete an account | DELETE | `/v3/partners/accounts/{accountID}` | [`V3\Partners\AccountsApi::deleteByAccountID()`](../src/Api/V3/Partners/AccountsApi.php#L75) |
| Remove Account IPs | DELETE | `/v3/partners/accounts/{accountID}/ips` | [`V3\Partners\Accounts\ByAccountID\IpsApi::deleteByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/IpsApi.php#L29) |
| List Account IPs | GET | `/v3/partners/accounts/{accountID}/ips` | [`V3\Partners\Accounts\ByAccountID\IpsApi::getByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/IpsApi.php#L51) |
| Add Account IPs | POST | `/v3/partners/accounts/{accountID}/ips` | [`V3\Partners\Accounts\ByAccountID\IpsApi::postByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/IpsApi.php#L74) |
| Get account offerings | GET | `/v3/partners/accounts/{accountID}/offerings` | [`V3\Partners\Accounts\ByAccountID\OfferingsApi::getByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/OfferingsApi.php#L23) |
| Update account offerings | PUT | `/v3/partners/accounts/{accountID}/offerings` | [`V3\Partners\Accounts\ByAccountID\OfferingsApi::putByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/OfferingsApi.php#L44) |
| Authenticate an account with single sign on | POST | `/v3/partners/accounts/{accountID}/sso` | [`V3\Partners\Accounts\ByAccountID\SsoApi::postByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/SsoApi.php#L16) |
| Get an account's state | GET | `/v3/partners/accounts/{accountID}/state` | [`V3\Partners\Accounts\ByAccountID\StateApi::getByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/StateApi.php#L22) |
| Update an account's state | PUT | `/v3/partners/accounts/{accountID}/state` | [`V3\Partners\Accounts\ByAccountID\StateApi::putByAccountID()`](../src/Api/V3/Partners/Accounts/ByAccountID/StateApi.php#L43) |
| Get all available offerings | GET | `/v3/partners/offerings` | [`V3\Partners\OfferingsApi::get()`](../src/Api/V3/Partners/OfferingsApi.php#L17) |
| Erase recipients' email data | POST | `/v3/recipients/erasejob` | [`V3\Recipients\ErasejobApi::post()`](../src/Api/V3/Recipients/ErasejobApi.php#L33) |
| Retrieve a list of scopes for which this user has access. | GET | `/v3/scopes` | [`V3\ScopesApi::get()`](../src/Api/V3/ScopesApi.php#L16) |
| Get a List of all IP Addresses on your Account | GET | `/v3/send_ips/ips` | [`V3\SendIps\IpsApi::get()`](../src/Api/V3/SendIps/IpsApi.php#L23) |
| Add a Twilio SendGrid IP Address | POST | `/v3/send_ips/ips` | [`V3\SendIps\IpsApi::post()`](../src/Api/V3/SendIps/IpsApi.php#L44) |
| Get Details for an IP Address | GET | `/v3/send_ips/ips/{ip}` | [`V3\SendIps\IpsApi::getByIp()`](../src/Api/V3/SendIps/IpsApi.php#L66) |
| Update Details for an IP Address | PATCH | `/v3/send_ips/ips/{ip}` | [`V3\SendIps\IpsApi::patchByIp()`](../src/Api/V3/SendIps/IpsApi.php#L89) |
| Get a List of Subusers Assigned to an IP | GET | `/v3/send_ips/ips/{ip}/subusers` | [`V3\SendIps\Ips\ByIp\SubusersApi::getByIp()`](../src/Api/V3/SendIps/Ips/ByIp/SubusersApi.php#L17) |
| Assign a Batch of Subusers to an IP | POST | `/v3/send_ips/ips/{ip}/subusers:batchAdd` | [`V3\SendIps\Ips\ByIp\SubusersBatchAddApi::postByIp()`](../src/Api/V3/SendIps/Ips/ByIp/SubusersBatchAddApi.php#L17) |
| Delete a Batch of Subusers from an IP | POST | `/v3/send_ips/ips/{ip}/subusers:batchDelete` | [`V3\SendIps\Ips\ByIp\SubusersBatchDeleteApi::postByIp()`](../src/Api/V3/SendIps/Ips/ByIp/SubusersBatchDeleteApi.php#L16) |
| GET all IP Pools that have Associated IPs | GET | `/v3/send_ips/pools` | [`V3\SendIps\PoolsApi::get()`](../src/Api/V3/SendIps/PoolsApi.php#L25) |
| Create an IP Pool with a Name and IP Assignments | POST | `/v3/send_ips/pools` | [`V3\SendIps\PoolsApi::post()`](../src/Api/V3/SendIps/PoolsApi.php#L49) |
| Delete IP Pool | DELETE | `/v3/send_ips/pools/{poolid}` | [`V3\SendIps\PoolsApi::deleteByPoolid()`](../src/Api/V3/SendIps/PoolsApi.php#L71) |
| Get Details for an IP Pool | GET | `/v3/send_ips/pools/{poolid}` | [`V3\SendIps\PoolsApi::getByPoolid()`](../src/Api/V3/SendIps/PoolsApi.php#L90) |
| Update an IP Pool Name | PUT | `/v3/send_ips/pools/{poolid}` | [`V3\SendIps\PoolsApi::putByPoolid()`](../src/Api/V3/SendIps/PoolsApi.php#L113) |
| Get IPs Assigned to an IP Pool | GET | `/v3/send_ips/pools/{poolid}/ips` | [`V3\SendIps\Pools\ByPoolid\IpsApi::getByPoolid()`](../src/Api/V3/SendIps/Pools/ByPoolid/IpsApi.php#L17) |
| Add a Batch of IPs to an IP Pool | POST | `/v3/send_ips/pools/{poolid}/ips:batchAdd` | [`V3\SendIps\Pools\ByPoolid\IpsBatchAddApi::postByPoolid()`](../src/Api/V3/SendIps/Pools/ByPoolid/IpsBatchAddApi.php#L17) |
| Delete a Batch of IPs from an IP Pool | POST | `/v3/send_ips/pools/{poolid}/ips:batchDelete` | [`V3\SendIps\Pools\ByPoolid\IpsBatchDeleteApi::postByPoolid()`](../src/Api/V3/SendIps/Pools/ByPoolid/IpsBatchDeleteApi.php#L16) |
| Get all Sender Identities | GET | `/v3/senders` | [`V3\SendersApi::get()`](../src/Api/V3/SendersApi.php#L25) |
| Create a Sender Identity | POST | `/v3/senders` | [`V3\SendersApi::post()`](../src/Api/V3/SendersApi.php#L44) |
| Delete a Sender Identity | DELETE | `/v3/senders/{sender_id}` | [`V3\SendersApi::deleteBySenderId()`](../src/Api/V3/SendersApi.php#L68) |
| View a Sender Identity | GET | `/v3/senders/{sender_id}` | [`V3\SendersApi::getBySenderId()`](../src/Api/V3/SendersApi.php#L89) |
| Update a Sender Identity | PATCH | `/v3/senders/{sender_id}` | [`V3\SendersApi::patchBySenderId()`](../src/Api/V3/SendersApi.php#L112) |
| Resend Sender Identity Verification | POST | `/v3/senders/{sender_id}/resend_verification` | [`V3\Senders\BySenderId\ResendVerificationApi::postBySenderId()`](../src/Api/V3/Senders/BySenderId/ResendVerificationApi.php#L15) |
| Create an SSO Certificate | POST | `/v3/sso/certificates` | [`V3\Sso\CertificatesApi::post()`](../src/Api/V3/Sso/CertificatesApi.php#L18) |
| Delete an SSO Certificate | DELETE | `/v3/sso/certificates/{cert_id}` | [`V3\Sso\CertificatesApi::deleteByCertId()`](../src/Api/V3/Sso/CertificatesApi.php#L40) |
| Get an SSO Certificate | GET | `/v3/sso/certificates/{cert_id}` | [`V3\Sso\CertificatesApi::getByCertId()`](../src/Api/V3/Sso/CertificatesApi.php#L61) |
| Update SSO Certificate | PATCH | `/v3/sso/certificates/{cert_id}` | [`V3\Sso\CertificatesApi::patchByCertId()`](../src/Api/V3/Sso/CertificatesApi.php#L82) |
| Get All SSO Integrations | GET | `/v3/sso/integrations` | [`V3\Sso\IntegrationsApi::get()`](../src/Api/V3/Sso/IntegrationsApi.php#L18) |
| Create an SSO Integration | POST | `/v3/sso/integrations` | [`V3\Sso\IntegrationsApi::post()`](../src/Api/V3/Sso/IntegrationsApi.php#L39) |
| Delete an SSO Integration | DELETE | `/v3/sso/integrations/{id}` | [`V3\Sso\IntegrationsApi::deleteById()`](../src/Api/V3/Sso/IntegrationsApi.php#L61) |
| Get an SSO Integration | GET | `/v3/sso/integrations/{id}` | [`V3\Sso\IntegrationsApi::getById()`](../src/Api/V3/Sso/IntegrationsApi.php#L80) |
| Update an SSO Integration | PATCH | `/v3/sso/integrations/{id}` | [`V3\Sso\IntegrationsApi::patchById()`](../src/Api/V3/Sso/IntegrationsApi.php#L103) |
| Get All SSO Certificates by Integration | GET | `/v3/sso/integrations/{integration_id}/certificates` | [`V3\Sso\Integrations\ByIntegrationId\CertificatesApi::getByIntegrationId()`](../src/Api/V3/Sso/Integrations/ByIntegrationId/CertificatesApi.php#L15) |
| Create an SSO Teammate. | POST | `/v3/sso/teammates` | [`V3\Sso\TeammatesApi::post()`](../src/Api/V3/Sso/TeammatesApi.php#L18) |
| Edit an SSO Teammate | PATCH | `/v3/sso/teammates/{username}` | [`V3\Sso\TeammatesApi::patchByUsername()`](../src/Api/V3/Sso/TeammatesApi.php#L40) |
| Retrieve global email statistics | GET | `/v3/stats` | [`V3\StatsApi::get()`](../src/Api/V3/StatsApi.php#L16) |
| List all Subusers | GET | `/v3/subusers` | [`V3\SubusersApi::get()`](../src/Api/V3/SubusersApi.php#L20) |
| Create Subuser | POST | `/v3/subusers` | [`V3\SubusersApi::post()`](../src/Api/V3/SubusersApi.php#L41) |
| Retrieve Subuser Reputations | GET | `/v3/subusers/reputations` | [`V3\Subusers\ReputationsApi::get()`](../src/Api/V3/Subusers/ReputationsApi.php#L15) |
| Retrieve email statistics for your subusers. | GET | `/v3/subusers/stats` | [`V3\Subusers\StatsApi::get()`](../src/Api/V3/Subusers/StatsApi.php#L15) |
| Retrieve monthly stats for all subusers | GET | `/v3/subusers/stats/monthly` | [`V3\Subusers\Stats\MonthlyApi::get()`](../src/Api/V3/Subusers/Stats/MonthlyApi.php#L15) |
| Retrieve the totals for each email statistic metric for all subusers. | GET | `/v3/subusers/stats/sums` | [`V3\Subusers\Stats\SumsApi::get()`](../src/Api/V3/Subusers/Stats/SumsApi.php#L15) |
| Delete a subuser | DELETE | `/v3/subusers/{subuser_name}` | [`V3\SubusersApi::deleteBySubuserName()`](../src/Api/V3/SubusersApi.php#L63) |
| Enable/disable a subuser | PATCH | `/v3/subusers/{subuser_name}` | [`V3\SubusersApi::patchBySubuserName()`](../src/Api/V3/SubusersApi.php#L82) |
| Get the Credits for a Subuser | GET | `/v3/subusers/{subuser_name}/credits` | [`V3\Subusers\BySubuserName\CreditsApi::getBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/CreditsApi.php#L15) |
| Update the Credits for a Subuser | PUT | `/v3/subusers/{subuser_name}/credits` | [`V3\Subusers\BySubuserName\CreditsApi::putBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/CreditsApi.php#L36) |
| Update the remaining credits for a Subuser | PATCH | `/v3/subusers/{subuser_name}/credits/remaining` | [`V3\Subusers\BySubuserName\Credits\RemainingApi::patchBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/Credits/RemainingApi.php#L16) |
| Update IPs assigned to a subuser | PUT | `/v3/subusers/{subuser_name}/ips` | [`V3\Subusers\BySubuserName\IpsApi::putBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/IpsApi.php#L17) |
| Retrieve the monthly email statistics for a single subuser | GET | `/v3/subusers/{subuser_name}/stats/monthly` | [`V3\Subusers\BySubuserName\Stats\MonthlyApi::getBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/Stats/MonthlyApi.php#L16) |
| Enable/Disable website access for a Subuser | PATCH | `/v3/subusers/{subuser_name}/website_access` | [`V3\Subusers\BySubuserName\WebsiteAccessApi::patchBySubuserName()`](../src/Api/V3/Subusers/BySubuserName/WebsiteAccessApi.php#L14) |
| Delete blocks | DELETE | `/v3/suppression/blocks` | [`V3\Suppression\BlocksApi::delete()`](../src/Api/V3/Suppression/BlocksApi.php#L19) |
| Retrieve all blocks | GET | `/v3/suppression/blocks` | [`V3\Suppression\BlocksApi::get()`](../src/Api/V3/Suppression/BlocksApi.php#L41) |
| Delete a specific block | DELETE | `/v3/suppression/blocks/{email}` | [`V3\Suppression\BlocksApi::deleteByEmail()`](../src/Api/V3/Suppression/BlocksApi.php#L62) |
| Retrieve a specific block | GET | `/v3/suppression/blocks/{email}` | [`V3\Suppression\BlocksApi::getByEmail()`](../src/Api/V3/Suppression/BlocksApi.php#L83) |
| Delete bounces | DELETE | `/v3/suppression/bounces` | [`V3\Suppression\BouncesApi::delete()`](../src/Api/V3/Suppression/BouncesApi.php#L20) |
| Retrieve all bounces | GET | `/v3/suppression/bounces` | [`V3\Suppression\BouncesApi::get()`](../src/Api/V3/Suppression/BouncesApi.php#L42) |
| Retrieve bounce classification totals | GET | `/v3/suppression/bounces/classifications` | [`V3\Suppression\Bounces\ClassificationsApi::get()`](../src/Api/V3/Suppression/Bounces/ClassificationsApi.php#L21) |
| Retrieve bounce classification over time by domain stats | GET | `/v3/suppression/bounces/classifications/{classification}` | [`V3\Suppression\Bounces\ClassificationsApi::getByClassification()`](../src/Api/V3/Suppression/Bounces/ClassificationsApi.php#L44) |
| Delete a bounce | DELETE | `/v3/suppression/bounces/{email}` | [`V3\Suppression\BouncesApi::deleteByEmail()`](../src/Api/V3/Suppression/BouncesApi.php#L65) |
| Retrieve a Bounce | GET | `/v3/suppression/bounces/{email}` | [`V3\Suppression\BouncesApi::getByEmail()`](../src/Api/V3/Suppression/BouncesApi.php#L86) |
| Delete invalid emails | DELETE | `/v3/suppression/invalid_emails` | [`V3\Suppression\InvalidEmailsApi::delete()`](../src/Api/V3/Suppression/InvalidEmailsApi.php#L19) |
| Retrieve all invalid emails | GET | `/v3/suppression/invalid_emails` | [`V3\Suppression\InvalidEmailsApi::get()`](../src/Api/V3/Suppression/InvalidEmailsApi.php#L41) |
| Delete a specific invalid email | DELETE | `/v3/suppression/invalid_emails/{email}` | [`V3\Suppression\InvalidEmailsApi::deleteByEmail()`](../src/Api/V3/Suppression/InvalidEmailsApi.php#L62) |
| Retrieve a specific invalid email | GET | `/v3/suppression/invalid_emails/{email}` | [`V3\Suppression\InvalidEmailsApi::getByEmail()`](../src/Api/V3/Suppression/InvalidEmailsApi.php#L83) |
| Delete spam reports | DELETE | `/v3/suppression/spam_reports` | [`V3\Suppression\SpamReportsApi::delete()`](../src/Api/V3/Suppression/SpamReportsApi.php#L19) |
| Retrieve all spam reports | GET | `/v3/suppression/spam_reports` | [`V3\Suppression\SpamReportsApi::get()`](../src/Api/V3/Suppression/SpamReportsApi.php#L41) |
| Delete a specific spam report | DELETE | `/v3/suppression/spam_reports/{email}` | [`V3\Suppression\SpamReportsApi::deleteByEmail()`](../src/Api/V3/Suppression/SpamReportsApi.php#L62) |
| Retrieve a specific spam report | GET | `/v3/suppression/spam_reports/{email}` | [`V3\Suppression\SpamReportsApi::getByEmail()`](../src/Api/V3/Suppression/SpamReportsApi.php#L83) |
| Retrieve all global suppressions | GET | `/v3/suppression/unsubscribes` | [`V3\Suppression\UnsubscribesApi::get()`](../src/Api/V3/Suppression/UnsubscribesApi.php#L16) |
| Retrieve all teammates | GET | `/v3/teammates` | [`V3\TeammatesApi::get()`](../src/Api/V3/TeammatesApi.php#L26) |
| Invite teammate | POST | `/v3/teammates` | [`V3\TeammatesApi::post()`](../src/Api/V3/TeammatesApi.php#L47) |
| Retrieve all pending teammates | GET | `/v3/teammates/pending` | [`V3\Teammates\PendingApi::get()`](../src/Api/V3/Teammates/PendingApi.php#L18) |
| Delete pending teammate | DELETE | `/v3/teammates/pending/{token}` | [`V3\Teammates\PendingApi::deleteByToken()`](../src/Api/V3/Teammates/PendingApi.php#L37) |
| Resend teammate invite | POST | `/v3/teammates/pending/{token}/resend` | [`V3\Teammates\Pending\ByToken\ResendApi::postByToken()`](../src/Api/V3/Teammates/Pending/ByToken/ResendApi.php#L16) |
| Get Teammate Subuser Access | GET | `/v3/teammates/{teammate_name}/subuser_access` | [`V3\Teammates\ByTeammateName\SubuserAccessApi::getByTeammateName()`](../src/Api/V3/Teammates/ByTeammateName/SubuserAccessApi.php#L18) |
| Delete teammate | DELETE | `/v3/teammates/{username}` | [`V3\TeammatesApi::deleteByUsername()`](../src/Api/V3/TeammatesApi.php#L71) |
| Retrieve specific teammate | GET | `/v3/teammates/{username}` | [`V3\TeammatesApi::getByUsername()`](../src/Api/V3/TeammatesApi.php#L92) |
| Update teammate's permissions | PATCH | `/v3/teammates/{username}` | [`V3\TeammatesApi::patchByUsername()`](../src/Api/V3/TeammatesApi.php#L113) |
| Retrieve paged transactional templates. | GET | `/v3/templates` | [`V3\TemplatesApi::get()`](../src/Api/V3/TemplatesApi.php#L23) |
| Create a transactional template. | POST | `/v3/templates` | [`V3\TemplatesApi::post()`](../src/Api/V3/TemplatesApi.php#L46) |
| Delete a template. | DELETE | `/v3/templates/{template_id}` | [`V3\TemplatesApi::deleteByTemplateId()`](../src/Api/V3/TemplatesApi.php#L68) |
| Retrieve a single transactional template. | GET | `/v3/templates/{template_id}` | [`V3\TemplatesApi::getByTemplateId()`](../src/Api/V3/TemplatesApi.php#L89) |
| Edit a transactional template. | PATCH | `/v3/templates/{template_id}` | [`V3\TemplatesApi::patchByTemplateId()`](../src/Api/V3/TemplatesApi.php#L110) |
| Duplicate a transactional template. | POST | `/v3/templates/{template_id}` | [`V3\TemplatesApi::postByTemplateId()`](../src/Api/V3/TemplatesApi.php#L134) |
| Create a new transactional template version. | POST | `/v3/templates/{template_id}/versions` | [`V3\Templates\ByTemplateId\VersionsApi::postByTemplateId()`](../src/Api/V3/Templates/ByTemplateId/VersionsApi.php#L18) |
| Delete a transactional template version. | DELETE | `/v3/templates/{template_id}/versions/{version_id}` | [`V3\Templates\ByTemplateId\VersionsApi::deleteByTemplateIdAndVersionId()`](../src/Api/V3/Templates/ByTemplateId/VersionsApi.php#L42) |
| Retrieve a specific transactional template version. | GET | `/v3/templates/{template_id}/versions/{version_id}` | [`V3\Templates\ByTemplateId\VersionsApi::getByTemplateIdAndVersionId()`](../src/Api/V3/Templates/ByTemplateId/VersionsApi.php#L63) |
| Edit a transactional template version. | PATCH | `/v3/templates/{template_id}/versions/{version_id}` | [`V3\Templates\ByTemplateId\VersionsApi::patchByTemplateIdAndVersionId()`](../src/Api/V3/Templates/ByTemplateId/VersionsApi.php#L84) |
| Activate a transactional template version. | POST | `/v3/templates/{template_id}/versions/{version_id}/activate` | [`V3\Templates\ByTemplateId\Versions\ByVersionId\ActivateApi::postByTemplateIdAndVersionId()`](../src/Api/V3/Templates/ByTemplateId/Versions/ByVersionId/ActivateApi.php#L16) |
| Retrieve Tracking Settings | GET | `/v3/tracking_settings` | [`V3\TrackingSettingsApi::get()`](../src/Api/V3/TrackingSettingsApi.php#L15) |
| Retrieve Click Track Settings | GET | `/v3/tracking_settings/click` | [`V3\TrackingSettings\ClickApi::get()`](../src/Api/V3/TrackingSettings/ClickApi.php#L16) |
| Update Click Tracking Settings | PATCH | `/v3/tracking_settings/click` | [`V3\TrackingSettings\ClickApi::patch()`](../src/Api/V3/TrackingSettings/ClickApi.php#L35) |
| Retrieve Google Analytics Settings | GET | `/v3/tracking_settings/google_analytics` | [`V3\TrackingSettings\GoogleAnalyticsApi::get()`](../src/Api/V3/TrackingSettings/GoogleAnalyticsApi.php#L15) |
| Update Google Analytics Settings | PATCH | `/v3/tracking_settings/google_analytics` | [`V3\TrackingSettings\GoogleAnalyticsApi::patch()`](../src/Api/V3/TrackingSettings/GoogleAnalyticsApi.php#L34) |
| Get Open Tracking Settings | GET | `/v3/tracking_settings/open` | [`V3\TrackingSettings\OpenApi::get()`](../src/Api/V3/TrackingSettings/OpenApi.php#L17) |
| Update Open Tracking Settings | PATCH | `/v3/tracking_settings/open` | [`V3\TrackingSettings\OpenApi::patch()`](../src/Api/V3/TrackingSettings/OpenApi.php#L36) |
| Retrieve Subscription Tracking Settings | GET | `/v3/tracking_settings/subscription` | [`V3\TrackingSettings\SubscriptionApi::get()`](../src/Api/V3/TrackingSettings/SubscriptionApi.php#L15) |
| Update Subscription Tracking Settings | PATCH | `/v3/tracking_settings/subscription` | [`V3\TrackingSettings\SubscriptionApi::patch()`](../src/Api/V3/TrackingSettings/SubscriptionApi.php#L34) |
| Get a user's account information. | GET | `/v3/user/account` | [`V3\User\AccountApi::get()`](../src/Api/V3/User/AccountApi.php#L15) |
| Retrieve your credit balance | GET | `/v3/user/credits` | [`V3\User\CreditsApi::get()`](../src/Api/V3/User/CreditsApi.php#L15) |
| Retrieve your account email address | GET | `/v3/user/email` | [`V3\User\EmailApi::get()`](../src/Api/V3/User/EmailApi.php#L17) |
| Update your account email address | PUT | `/v3/user/email` | [`V3\User\EmailApi::put()`](../src/Api/V3/User/EmailApi.php#L36) |
| Update your password | PUT | `/v3/user/password` | [`V3\User\PasswordApi::put()`](../src/Api/V3/User/PasswordApi.php#L16) |
| Get a user's profile | GET | `/v3/user/profile` | [`V3\User\ProfileApi::get()`](../src/Api/V3/User/ProfileApi.php#L16) |
| Update a user's profile | PATCH | `/v3/user/profile` | [`V3\User\ProfileApi::patch()`](../src/Api/V3/User/ProfileApi.php#L35) |
| Retrieve all scheduled sends | GET | `/v3/user/scheduled_sends` | [`V3\User\ScheduledSendsApi::get()`](../src/Api/V3/User/ScheduledSendsApi.php#L25) |
| Cancel or pause a scheduled send | POST | `/v3/user/scheduled_sends` | [`V3\User\ScheduledSendsApi::post()`](../src/Api/V3/User/ScheduledSendsApi.php#L46) |
| Delete a cancellation or pause from a scheduled send | DELETE | `/v3/user/scheduled_sends/{batch_id}` | [`V3\User\ScheduledSendsApi::deleteByBatchId()`](../src/Api/V3/User/ScheduledSendsApi.php#L70) |
| Retrieve scheduled send | GET | `/v3/user/scheduled_sends/{batch_id}` | [`V3\User\ScheduledSendsApi::getByBatchId()`](../src/Api/V3/User/ScheduledSendsApi.php#L91) |
| Update a scheduled send | PATCH | `/v3/user/scheduled_sends/{batch_id}` | [`V3\User\ScheduledSendsApi::patchByBatchId()`](../src/Api/V3/User/ScheduledSendsApi.php#L114) |
| Retrieve current Enforced TLS settings. | GET | `/v3/user/settings/enforced_tls` | [`V3\User\Settings\EnforcedTlsApi::get()`](../src/Api/V3/User/Settings/EnforcedTlsApi.php#L17) |
| Update Enforced TLS settings | PATCH | `/v3/user/settings/enforced_tls` | [`V3\User\Settings\EnforcedTlsApi::patch()`](../src/Api/V3/User/Settings/EnforcedTlsApi.php#L38) |
| Retrieve your username | GET | `/v3/user/username` | [`V3\User\UsernameApi::get()`](../src/Api/V3/User/UsernameApi.php#L17) |
| Update your username | PUT | `/v3/user/username` | [`V3\User\UsernameApi::put()`](../src/Api/V3/User/UsernameApi.php#L36) |
| Create a new Event Webhook | POST | `/v3/user/webhooks/event/settings` | [`V3\User\Webhooks\Event\SettingsApi::post()`](../src/Api/V3/User/Webhooks/Event/SettingsApi.php#L24) |
| Retrieve all of your Event Webhooks. | GET | `/v3/user/webhooks/event/settings/all` | [`V3\User\Webhooks\Event\Settings\AllApi::get()`](../src/Api/V3/User/Webhooks/Event/Settings/AllApi.php#L16) |
| Get Signed Event Webhook's Public Key | GET | `/v3/user/webhooks/event/settings/signed/{id}` | [`V3\User\Webhooks\Event\Settings\SignedApi::getById()`](../src/Api/V3/User/Webhooks/Event/Settings/SignedApi.php#L20) |
| Toggle signature verification for a single Event Webhook by ID | PATCH | `/v3/user/webhooks/event/settings/signed/{id}` | [`V3\User\Webhooks\Event\Settings\SignedApi::patchById()`](../src/Api/V3/User/Webhooks/Event/Settings/SignedApi.php#L43) |
| Delete a single Event Webhook by ID. | DELETE | `/v3/user/webhooks/event/settings/{id}` | [`V3\User\Webhooks\Event\SettingsApi::deleteById()`](../src/Api/V3/User/Webhooks/Event/SettingsApi.php#L48) |
| Get the settings for a single Event Webhook. | GET | `/v3/user/webhooks/event/settings/{id}` | [`V3\User\Webhooks\Event\SettingsApi::getById()`](../src/Api/V3/User/Webhooks/Event/SettingsApi.php#L69) |
| Update a single Event Webhook by ID. | PATCH | `/v3/user/webhooks/event/settings/{id}` | [`V3\User\Webhooks\Event\SettingsApi::patchById()`](../src/Api/V3/User/Webhooks/Event/SettingsApi.php#L94) |
| Test an Event Webhook's settings | POST | `/v3/user/webhooks/event/test` | [`V3\User\Webhooks\Event\TestApi::post()`](../src/Api/V3/User/Webhooks/Event/TestApi.php#L14) |
| Retrieve all parse settings | GET | `/v3/user/webhooks/parse/settings` | [`V3\User\Webhooks\Parse\SettingsApi::get()`](../src/Api/V3/User/Webhooks/Parse/SettingsApi.php#L22) |
| Create a parse setting | POST | `/v3/user/webhooks/parse/settings` | [`V3\User\Webhooks\Parse\SettingsApi::post()`](../src/Api/V3/User/Webhooks/Parse/SettingsApi.php#L43) |
| Delete a parse setting | DELETE | `/v3/user/webhooks/parse/settings/{hostname}` | [`V3\User\Webhooks\Parse\SettingsApi::deleteByHostname()`](../src/Api/V3/User/Webhooks/Parse/SettingsApi.php#L67) |
| Retrieve a specific parse setting | GET | `/v3/user/webhooks/parse/settings/{hostname}` | [`V3\User\Webhooks\Parse\SettingsApi::getByHostname()`](../src/Api/V3/User/Webhooks/Parse/SettingsApi.php#L88) |
| Update a parse setting | PATCH | `/v3/user/webhooks/parse/settings/{hostname}` | [`V3\User\Webhooks\Parse\SettingsApi::patchByHostname()`](../src/Api/V3/User/Webhooks/Parse/SettingsApi.php#L111) |
| Retrieves Inbound Parse Webhook statistics. | GET | `/v3/user/webhooks/parse/stats` | [`V3\User\Webhooks\Parse\StatsApi::get()`](../src/Api/V3/User/Webhooks/Parse/StatsApi.php#L16) |
| Retrieve all webhook security policies for your account | GET | `/v3/user/webhooks/security/policies` | [`V3\User\Webhooks\Security\PoliciesApi::get()`](../src/Api/V3/User/Webhooks/Security/PoliciesApi.php#L26) |
| Create a new webhook security policy | POST | `/v3/user/webhooks/security/policies` | [`V3\User\Webhooks\Security\PoliciesApi::post()`](../src/Api/V3/User/Webhooks/Security/PoliciesApi.php#L45) |
| Delete a specific webhook security policy | DELETE | `/v3/user/webhooks/security/policies/{id}` | [`V3\User\Webhooks\Security\PoliciesApi::deleteById()`](../src/Api/V3/User/Webhooks/Security/PoliciesApi.php#L67) |
| Retrieve a specific webhook security policy | GET | `/v3/user/webhooks/security/policies/{id}` | [`V3\User\Webhooks\Security\PoliciesApi::getById()`](../src/Api/V3/User/Webhooks/Security/PoliciesApi.php#L90) |
| Update an existing webhook security policy | PATCH | `/v3/user/webhooks/security/policies/{id}` | [`V3\User\Webhooks\Security\PoliciesApi::patchById()`](../src/Api/V3/User/Webhooks/Security/PoliciesApi.php#L111) |
| Validate an email | POST | `/v3/validations/email` | [`V3\Validations\EmailApi::post()`](../src/Api/V3/Validations/EmailApi.php#L15) |
| This request lists all of a user's Bulk Email Validation Jobs. | GET | `/v3/validations/email/jobs` | [`V3\Validations\Email\JobsApi::get()`](../src/Api/V3/Validations/Email/JobsApi.php#L19) |
| Request a presigned URL and headers for Bulk Email Address Validation list upload. | PUT | `/v3/validations/email/jobs` | [`V3\Validations\Email\JobsApi::put()`](../src/Api/V3/Validations/Email/JobsApi.php#L38) |
| This request returns a single Bulk Email Validation Job. | GET | `/v3/validations/email/jobs/{job_id}` | [`V3\Validations\Email\JobsApi::getByJobId()`](../src/Api/V3/Validations/Email/JobsApi.php#L60) |
| Get All Verified Senders | GET | `/v3/verified_senders` | [`V3\VerifiedSendersApi::get()`](../src/Api/V3/VerifiedSendersApi.php#L23) |
| Create Verified Sender Request | POST | `/v3/verified_senders` | [`V3\VerifiedSendersApi::post()`](../src/Api/V3/VerifiedSendersApi.php#L44) |
| Domain Warn List | GET | `/v3/verified_senders/domains` | [`V3\VerifiedSenders\DomainsApi::get()`](../src/Api/V3/VerifiedSenders/DomainsApi.php#L15) |
| Resend Verified Sender Request | POST | `/v3/verified_senders/resend/{id}` | [`V3\VerifiedSenders\ResendApi::postById()`](../src/Api/V3/VerifiedSenders/ResendApi.php#L15) |
| Completed Steps | GET | `/v3/verified_senders/steps_completed` | [`V3\VerifiedSenders\StepsCompletedApi::get()`](../src/Api/V3/VerifiedSenders/StepsCompletedApi.php#L15) |
| Verify Sender Request | GET | `/v3/verified_senders/verify/{token}` | [`V3\VerifiedSenders\VerifyApi::getByToken()`](../src/Api/V3/VerifiedSenders/VerifyApi.php#L15) |
| Delete Verified Sender | DELETE | `/v3/verified_senders/{id}` | [`V3\VerifiedSendersApi::deleteById()`](../src/Api/V3/VerifiedSendersApi.php#L66) |
| Edit Verified Sender | PATCH | `/v3/verified_senders/{id}` | [`V3\VerifiedSendersApi::patchById()`](../src/Api/V3/VerifiedSendersApi.php#L85) |
| Email DNS records to a co-worker | POST | `/v3/whitelabel/dns/email` | [`V3\Whitelabel\Dns\EmailApi::post()`](../src/Api/V3/Whitelabel/Dns/EmailApi.php#L14) |
| List all authenticated domains | GET | `/v3/whitelabel/domains` | [`V3\Whitelabel\DomainsApi::get()`](../src/Api/V3/Whitelabel/DomainsApi.php#L22) |
| Authenticate a domain | POST | `/v3/whitelabel/domains` | [`V3\Whitelabel\DomainsApi::post()`](../src/Api/V3/Whitelabel/DomainsApi.php#L43) |
| Get the default authentication | GET | `/v3/whitelabel/domains/default` | [`V3\Whitelabel\Domains\DefaultModelApi::get()`](../src/Api/V3/Whitelabel/Domains/DefaultModelApi.php#L16) |
| Disassociate an authenticated domain from a given user. | DELETE | `/v3/whitelabel/domains/subuser` | [`V3\Whitelabel\Domains\SubuserApi::delete()`](../src/Api/V3/Whitelabel/Domains/SubuserApi.php#L15) |
| List the authenticated domain associated with the given user. | GET | `/v3/whitelabel/domains/subuser` | [`V3\Whitelabel\Domains\SubuserApi::get()`](../src/Api/V3/Whitelabel/Domains/SubuserApi.php#L34) |
| List all the authenticated domains associated with the given user. | GET | `/v3/whitelabel/domains/subuser/all` | [`V3\Whitelabel\Domains\Subuser\AllApi::get()`](../src/Api/V3/Whitelabel/Domains/Subuser/AllApi.php#L15) |
| Delete an authenticated domain. | DELETE | `/v3/whitelabel/domains/{domain_id}` | [`V3\Whitelabel\DomainsApi::deleteByDomainId()`](../src/Api/V3/Whitelabel/DomainsApi.php#L65) |
| Retrieve an authenticated domain | GET | `/v3/whitelabel/domains/{domain_id}` | [`V3\Whitelabel\DomainsApi::getByDomainId()`](../src/Api/V3/Whitelabel/DomainsApi.php#L86) |
| Update an authenticated domain | PATCH | `/v3/whitelabel/domains/{domain_id}` | [`V3\Whitelabel\DomainsApi::patchByDomainId()`](../src/Api/V3/Whitelabel/DomainsApi.php#L107) |
| Disassociate an authenticated domain from a given user for users with up to five associate | DELETE | `/v3/whitelabel/domains/{domain_id}/subuser` | [`V3\Whitelabel\Domains\ByDomainId\SubuserApi::deleteByDomainId()`](../src/Api/V3/Whitelabel/Domains/ByDomainId/SubuserApi.php#L17) |
| Associate an authenticated domain with a given user. | POST | `/v3/whitelabel/domains/{domain_id}/subuser` | [`V3\Whitelabel\Domains\ByDomainId\SubuserApi::postByDomainId()`](../src/Api/V3/Whitelabel/Domains/ByDomainId/SubuserApi.php#L38) |
| Associate an authenticated domain with a given user, for up to five domains. | POST | `/v3/whitelabel/domains/{domain_id}/subuser:add` | [`V3\Whitelabel\Domains\ByDomainId\SubuserAddApi::postByDomainId()`](../src/Api/V3/Whitelabel/Domains/ByDomainId/SubuserAddApi.php#L16) |
| Add an IP to an authenticated domain | POST | `/v3/whitelabel/domains/{id}/ips` | [`V3\Whitelabel\Domains\ById\IpsApi::postById()`](../src/Api/V3/Whitelabel/Domains/ById/IpsApi.php#L19) |
| Remove an IP from an authenticated domain. | DELETE | `/v3/whitelabel/domains/{id}/ips/{ip}` | [`V3\Whitelabel\Domains\ById\IpsApi::deleteByIdAndIp()`](../src/Api/V3/Whitelabel/Domains/ById/IpsApi.php#L43) |
| Validate a domain authentication. | POST | `/v3/whitelabel/domains/{id}/validate` | [`V3\Whitelabel\Domains\ById\ValidateApi::postById()`](../src/Api/V3/Whitelabel/Domains/ById/ValidateApi.php#L16) |
| Retrieve all reverse DNS records | GET | `/v3/whitelabel/ips` | [`V3\Whitelabel\IpsApi::get()`](../src/Api/V3/Whitelabel/IpsApi.php#L20) |
| Set up reverse DNS | POST | `/v3/whitelabel/ips` | [`V3\Whitelabel\IpsApi::post()`](../src/Api/V3/Whitelabel/IpsApi.php#L41) |
| Delete a reverse DNS record | DELETE | `/v3/whitelabel/ips/{id}` | [`V3\Whitelabel\IpsApi::deleteById()`](../src/Api/V3/Whitelabel/IpsApi.php#L63) |
| Retrieve a reverse DNS record | GET | `/v3/whitelabel/ips/{id}` | [`V3\Whitelabel\IpsApi::getById()`](../src/Api/V3/Whitelabel/IpsApi.php#L84) |
| Validate a reverse DNS record | POST | `/v3/whitelabel/ips/{id}/validate` | [`V3\Whitelabel\Ips\ById\ValidateApi::postById()`](../src/Api/V3/Whitelabel/Ips/ById/ValidateApi.php#L16) |
| Retrieve all branded links | GET | `/v3/whitelabel/links` | [`V3\Whitelabel\LinksApi::get()`](../src/Api/V3/Whitelabel/LinksApi.php#L21) |
| Create a branded link | POST | `/v3/whitelabel/links` | [`V3\Whitelabel\LinksApi::post()`](../src/Api/V3/Whitelabel/LinksApi.php#L42) |
| Retrieve the default branded link | GET | `/v3/whitelabel/links/default` | [`V3\Whitelabel\Links\DefaultModelApi::get()`](../src/Api/V3/Whitelabel/Links/DefaultModelApi.php#L16) |
| Disassociate a branded link from a subuser | DELETE | `/v3/whitelabel/links/subuser` | [`V3\Whitelabel\Links\SubuserApi::delete()`](../src/Api/V3/Whitelabel/Links/SubuserApi.php#L15) |
| Retrieve a subuser's branded link | GET | `/v3/whitelabel/links/subuser` | [`V3\Whitelabel\Links\SubuserApi::get()`](../src/Api/V3/Whitelabel/Links/SubuserApi.php#L34) |
| Delete a branded link | DELETE | `/v3/whitelabel/links/{id}` | [`V3\Whitelabel\LinksApi::deleteById()`](../src/Api/V3/Whitelabel/LinksApi.php#L64) |
| Retrieve a branded link | GET | `/v3/whitelabel/links/{id}` | [`V3\Whitelabel\LinksApi::getById()`](../src/Api/V3/Whitelabel/LinksApi.php#L85) |
| Update a branded link | PATCH | `/v3/whitelabel/links/{id}` | [`V3\Whitelabel\LinksApi::patchById()`](../src/Api/V3/Whitelabel/LinksApi.php#L106) |
| Validate a branded link | POST | `/v3/whitelabel/links/{id}/validate` | [`V3\Whitelabel\Links\ById\ValidateApi::postById()`](../src/Api/V3/Whitelabel/Links/ById/ValidateApi.php#L16) |
| Associate a branded link with a subuser | POST | `/v3/whitelabel/links/{link_id}/subuser` | [`V3\Whitelabel\Links\ByLinkId\SubuserApi::postByLinkId()`](../src/Api/V3/Whitelabel/Links/ByLinkId/SubuserApi.php#L16) |
