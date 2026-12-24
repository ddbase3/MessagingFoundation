<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of MessagingFoundation for BASE3 Framework.
 *
 * MessagingFoundation defines protocol-neutral messaging contracts.
 * It provides shared APIs, DTOs, events and exceptions for BASE3.
 * Storage, delivery and queues belong to implementation plugins.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/messagingfoundation
 * https://github.com/ddbase3/MessagingFoundation
 **********************************************************************/

namespace Base3\MessagingFoundation\Dto;

use InvalidArgumentException;

/**
 * Immutable output of generation, not a message envelope or delivery instruction.
 */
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
