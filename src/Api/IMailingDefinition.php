<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Api;

use Base3\MessagingFoundation\Dto\MailingExecutionContext;
use Base3\MessagingFoundation\Dto\MailingContent;
use Base3\CoreFoundation\Usermanager\User;

/** Read-only discoverable message definition with recipient-specific report generation. */
interface IMailingDefinition extends IMessageTypeDefinition {
	/**
	 * @return array{policy:string,data:array} Default discoverable job execution policy.
	 * No state is read or written; identity is supplied by the worker.
	 */
	public function getDefaultPolicy(): array;

	/** @return array Default values for getConfigurationSchema(); not message template settings. Read-only. */
	public function getDefaultConfiguration(): array;

	/** @return array JSON schema of the editable report configuration, not placeholders. */
	public function getConfigurationSchema(): array;

	/**
	 * Produce report data and attachments for exactly one verified recipient.
	 * @param array $configuration Effective, validated configuration
	 * @param User $recipient Trusted authority-scoped account, not the current worker actor
	 * @param MailingExecutionContext $context Run identity, instant, mode and authority
	 * @return MailingContent Structured scalar placeholders and durable attachments
	 * @throws \Throwable On denied domain access, generation or storage failure
	 * Implementations must explicitly authorize confidential data for the recipient and,
	 * for preview, the viewing actor. They never dispatch mail or mutate domain data.
	 * Preview must not create persistent files; attachment descriptors may be returned.
	 * Attachments in regular/test runs must remain accessible for retries; their owner
	 * is responsible for access, retention and deletion.
	 */
	public function generate(array $configuration, User $recipient, MailingExecutionContext $context): MailingContent;
}
