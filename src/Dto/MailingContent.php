<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Dto;

use InvalidArgumentException;

/** Immutable output of generation, not a message envelope or delivery instruction. */
final class MailingContent {
	/**
	 * @param array<string,scalar|null> $placeholders Values for the existing renderer
	 * @param list<MessageAttachment> $attachments Data-owner-managed attachment references
	 * @throws InvalidArgumentException On invalid values; performs no I/O.
	 */
	public function __construct(
		public readonly array $placeholders,
		public readonly array $attachments = []
	) {
		foreach ($placeholders as $key => $value) {
			if (!is_string($key) || $key === '' || (!is_scalar($value) && $value !== null)) throw new InvalidArgumentException('Invalid mailing placeholder.');
		}
		if (!array_is_list($attachments)) throw new InvalidArgumentException('Invalid mailing attachments.');
		foreach ($attachments as $attachment) if (!$attachment instanceof MessageAttachment) throw new InvalidArgumentException('Invalid mailing attachment.');
	}
}
