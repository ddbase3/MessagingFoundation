# Send email from a BASE3 plugin with MessageHub

Build **ReportMailer** to send a report-ready email to an approved operations mailbox. When a report finishes, your existing job calls one method and receives a queue ID.

```php
$queueId = $this->reportMailer->queueEmail('reports@example.org', 'Q1', 'en');
```

The expected subject is **Report Q1 is ready**. Replace the example address with a controlled mailbox. For a registered user's own notification preferences, call [notifyUser](#personal-notifications) instead.

**Already have a plugin?** Add the two dependencies below, copy the definition, translations and service into your namespace, then add the service binding to your existing plugin. Keep your existing entry point.

## Create the plugin

Create these files relative to the module directory your host loads. The example uses `plugin/ReportMailer/`. Each heading below names a file relative to that directory. The host must provide MessageHub, a working queue database and an enabled SMTP transport. The consumer imports only public Foundation contracts.

### 1. `base3.json`

```json
{
	"manifestVersion": 1,
	"name": "ReportMailer",
	"namespace": "Base3\\ReportMailer",
	"version": "5.0.0",
	"description": "Send report completion messages through MessageHub.",
	"dependencies": {
		"CoreFoundation": ">=5.0.0",
		"MessagingFoundation": ">=5.0.0"
	}
}
```

### 2. `src/Message/ReportReadyMessageTypeDefinition.php`

The ClassMap discovers this class through `IMessageTypeDefinition`. The base class supplies a lowercase component name and enabled defaults. Keep the short class name unique and keep the message ID stable across releases. MessageHub uses that ID to find templates and personal choices.

```php
<?php declare(strict_types=1);

namespace Base3\ReportMailer\Message;

use Base3\CoreFoundation\Translation\Api\ITranslation;
use Base3\MessagingFoundation\Base\AbstractMessageTypeDefinition;

final class ReportReadyMessageTypeDefinition extends AbstractMessageTypeDefinition {
	public function __construct(private readonly ITranslation $translation) {}

	public static function getId(): string { return 'reportmailer.ready'; }

	private function text(string $key): string {
		return $this->translation->translate('Display', 'reportmailer_ready', $key);
	}

	public function getLabel(): string { return $this->text('label'); }
	public function getDescription(): string { return $this->text('description'); }

	public function getSchema(): array {
		return ['type' => 'object', 'properties' => ['report' => ['type' => 'string']],
			'required' => ['report']];
	}

	public function getPlaceholders(): array {
		return [['name' => 'report', 'label' => $this->text('report_label'),
			'description' => $this->text('report_help'), 'required' => true, 'example' => 'Q1']];
	}

	public function getDefaultVariants(): array {
		return [
			'en' => [
				'subject' => 'Report {{report}} is ready',
				'body_text' => 'You can now open report {{report}}.',
				'body_html' => '<p>You can now open report <strong>{{report}}</strong>.</p>',
				'fallback_flag' => true
			],
			'de' => [
				'subject' => 'Bericht {{report}} ist fertig',
				'body_text' => 'Sie können den Bericht {{report}} jetzt öffnen.',
				'body_html' => '<p>Sie können den Bericht <strong>{{report}}</strong> jetzt öffnen.</p>',
				'fallback_flag' => false
			]
		];
	}
}
```

### 3. `lang/Display/en.ini`

These strings describe the type and its placeholder in the administrator interface. The message variants above supply the recipient's email content. Add the same keys to each interface language your plugin supports.

```ini
[reportmailer_ready]
label = "Report ready"
description = "Sent when a report is available."
report_label = "Report name"
report_help = "The display name of the completed report, for example Q1."
```

### 4. `lang/Display/de.ini`

```ini
[reportmailer_ready]
label = "Bericht fertig"
description = "Wird versendet, wenn ein Bericht verfügbar ist."
report_label = "Berichtsname"
report_help = "Anzeigename des fertigen Berichts, beispielsweise Q1."
```

### 5. `src/Service/ReportMailer.php`

Use an address from trusted configuration for the operations mailbox. Validate business inputs before rendering. The schema documents the context. The renderer replaces scalar values, escapes them in HTML and can leave unknown tokens in the output.

```php
<?php declare(strict_types=1);

namespace Base3\ReportMailer\Service;

use Base3\CoreFoundation\Usermanager\User;
use Base3\MessagingFoundation\Api\IMessageRenderer;
use Base3\MessagingFoundation\Api\IMessageService;
use Base3\MessagingFoundation\Dto\Message;
use Base3\MessagingFoundation\Dto\MessageAddress;
use Base3\ReportMailer\Message\ReportReadyMessageTypeDefinition;

final class ReportMailer {
	public function __construct(
		private readonly IMessageRenderer $renderer,
		private readonly IMessageService $messages
	) {}

	private function render(string $report, string $language): Message {
		if (trim($report) === '' || strpbrk($report, "\r\n") !== false) {
			throw new \InvalidArgumentException('Invalid report name.');
		}
		return $this->renderer->render(ReportReadyMessageTypeDefinition::getId(),
			$language, ['report' => $report]);
	}

	public function queueEmail(string $mailbox, string $report, string $language, array $attachments = []): string {
		if (!filter_var($mailbox, FILTER_VALIDATE_EMAIL)) {
			throw new \InvalidArgumentException('Invalid report mailbox.');
		}
		$message = $this->render($report, $language)
			->withRecipients([new MessageAddress('to', $mailbox)])
			->withAttachments($attachments);
		return $this->messages->enqueue($message, 'smtp');
	}

	public function notifyUser(User $recipient, string $report, string $language, array $attachments = []): array {
		$message = $this->render($report, $language)->withAttachments($attachments);
		return $this->messages->notify($message, (string)$recipient->id, (string)$recipient->userid);
	}
}
```

### 6. `src/ReportMailerPlugin.php`

Bind the service once. The container resolves the renderer and delivery service when constructing it. No registration call, synchronization job or template seed is needed.

```php
<?php declare(strict_types=1);

namespace Base3\ReportMailer;

use Base3\CoreFoundation\Api\IContainer;
use Base3\CoreFoundation\Api\IPlugin;
use Base3\MessagingFoundation\Api\IMessageRenderer;
use Base3\MessagingFoundation\Api\IMessageService;
use Base3\ReportMailer\Service\ReportMailer;

final class ReportMailerPlugin implements IPlugin {
	public function __construct(private readonly IContainer $container) {}

	public static function getName(): string { return 'reportmailerplugin'; }

	public function init() {
		$this->container
			->set(self::getName(), $this, IContainer::SHARED)
			->set(ReportMailer::class, fn($c) => new ReportMailer(
				$c->get(IMessageRenderer::class),
				$c->get(IMessageService::class)
			), IContainer::SHARED | IContainer::NOOVERWRITE);
	}
}
```

## Send the first email

1. Enable the module in the host and rebuild its ClassMap and constructor cache. In MessageHub, find **Report ready** under message types. Check that the template and English variant are enabled.
2. In Transports, enable `smtp`. Set the host, port, encryption, certificate verification, authentication and sender address for your test server. Keep secrets in deployment configuration. Enable the queue worker with `messagequeueworkerjob.active = 1` and ensure the host runs it.
3. Inject `Base3\ReportMailer\Service\ReportMailer` into the job that produces the report. If the job has an explicit factory, supply `$c->get(ReportMailer::class)` there. A separate consuming module must declare its dependency on ReportMailer.
4. Call the service after the report is committed and the destination has been authorized. Loading the plugin alone sends nothing.

```php
use Base3\ReportMailer\Service\ReportMailer;

// Inside the report job or its existing completion handler
public function __construct(private readonly ReportMailer $reportMailer) {}

public function onReportCompleted(string $approvedMailbox, string $reportName): string {
	return $this->reportMailer->queueEmail($approvedMailbox, $reportName, 'en');
}
```

5. Find the returned ID in the queue. Check the delivery record, then the test mailbox. For Q1 the plain text should read “You can now open report Q1.” A queue ID confirms scheduling. SMTP acceptance alone cannot confirm inbox delivery.

The example explicitly selects SMTP for an operational email. To delegate transport selection to administrators, call `enqueue($message)` and configure the template default and system default appropriately. For an immediate attempt use `sendNow($message, 'smtp')`. It also creates a queue record. To delay a queued email by 15 minutes use `enqueue($message, 'smtp', 100, time() + 900)`. Check the first job before retrying an ambiguous outcome to prevent duplicate mailings.

## Personal notifications

```php
$ids = $this->reportMailer->notifyUser($recipient, 'Q1', 'de');
```

Obtain the authorized recipient from the host user manager. Pass the native ID and exact login together. Render separately for each user. Never attach explicit addresses to a personal notification or follow an empty result with a direct email.

* Set the permitted channels and personal defaults on the template. An unrestricted template offers all enabled personal transports usable by that account. Only the template or global default is inherited automatically.
* Grant `mynotificationssettingstab` to let users edit each active global type under My Notifications. Grant `messengersettingstab` separately for inbox access and enable `inapp` for delivery. Mail requires a valid account address. Phone and chat require externally verified destinations matching the native ID and login.
* Choose Messenger and one mail service to receive both. Clearing the last channel saves an explicit opt-out. Restoring defaults removes the override. An opt-out yields an empty array. Otherwise the result maps available channels to queue IDs. If no selected target is usable, delivery can raise an exception.
* To attempt delivery immediately pass `true` as the fourth argument of `IMessageService::notify`. For scheduled delivery pass `false` and a Unix timestamp as the fifth argument.

## Add attachments

### Email a file that already exists

```php
use Base3\MessagingFoundation\Dto\MessageAttachment;

$pdf = new MessageAttachment($trustedAbsolutePath, 'Q1.pdf', 'application/pdf');
$id = $this->reportMailer->queueEmail($approvedMailbox, 'Q1', 'en', [$pdf]);
```

Use a private, application-controlled file. Every worker must be able to read the same bytes through the last retry. A request upload may disappear too early. Your plugin owns cleanup. A path supplies neither a document identity nor a read permission. MessageHub cannot derive a protected platform view from it. Never send the filesystem path as a URL.

### Provide a platform view for an archived or generated document

Use a source for any document that must remain viewable after email delivery or travel through a link-only channel. Here `$source` is your plugin's implementation of `IMessageAttachmentSource`. The references identify immutable versions in your document system.

```php
use Base3\MessagingFoundation\Dto\MessageAttachment;

$pdf = new MessageAttachment('', 'Q1.pdf', 'application/pdf', false, '',
	$source::getName(), $pdfVersion);
$csv = new MessageAttachment('', 'Q1.csv', 'text/csv', false, '',
	$source::getName(), $csvVersion);
$ids = $this->reportMailer->notifyUser($recipient, 'Q1', 'en', [$pdf, $csv]);
```

The positional arguments are path, display name, MIME type, inline flag, content ID, source name and reference. Leave the path and content ID empty for a source. Each format needs its own reference. The DTO is immutable. Calling `withAttachments()` again replaces the list.

| Delivery | Protected link | Materialized file |
| --- | --- | --- |
| SMTP with a local path | No | Yes |
| SMTP with a source | Yes | Yes |
| Messenger or link-only transport with a source | Yes | No |

### Implement the source in the document owner

Implement [IMessageAttachmentSource](../src/Api/IMessageAttachmentSource.php) under your plugin's `src/`. Give it a unique lowercase static `getName()`. The ClassMap resolves that name when the worker processes the message.

1. Choose a stable version. For a stored PDF keep its archive version ID. For generated content pin the input snapshot, format, language, layout revision and effective date. Retries and later views must reproduce the same version.
2. In `viewUrl(string $reference, Message $message): string` resolve the version and verify every intended recipient. Return an absolute HTTPS link to the protected view without credentials. Reject missing, expired or unauthorized versions. Do not generate bytes here.
3. The view must authorize the signed-in viewer against that version on every request. Test forwarded links and revoked permissions. A worker's privileges cannot authorize a recipient. Revoking platform access cannot recall files already emailed.
4. In `contents(string $reference, Message $message): string` verify access again. Read the archived bytes or invoke the same versioned generator as the view. Enforce size limits and return raw bytes. Throw on failure. MessageHub stages temporary files for capable transports and appends the view URL to the text and HTML bodies.
5. Exercise both paths using [DemoDocumentDisplay](../../MessageHubDemo/src/Display/DemoDocumentDisplay.php) and the [tested consumer](../../MessageHubDemo/docs/examples/DemoNotificationConsumer.php). The demo uses a fixed, non-personal JSON document and an administrator-only view. Set `base.url` to the HTTPS application root. Private reports require resource-specific access checks.

## Maintain templates and diagnose delivery

Administrators can edit English and German defaults, reset them and add languages such as French or Spanish. Stored changes take precedence. Keep one enabled fallback. A missing locale uses the fallback. A disabled selected variant raises an error. Verify custom variants whenever a release adds required placeholders.

| Symptom | First check |
| --- | --- |
| Type missing | Manifest namespace, enabled module, class path, ClassMap and duplicate IDs |
| Literal token in mail | Match the context key `report` to `{{report}}` in every variant |
| Queue entry stays pending | Worker scheduling, due time, queue database and worker logs |
| SMTP failure | Transport status, sender authorization, TLS, credentials and delivery log |
| No personal channels | Template restrictions, enabled transports, account address and recipient permissions |
| Attachment missing | Worker path visibility, source discovery, version rights and transport file support |

For acceptance, send to a controlled mailbox, compare the attachment with its protected view, deny an unrelated account, revoke access and retry. Repeat with Messenger only and verify that the generator is never called for delivery. Finally opt out and confirm that no personal queue entry appears.
