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

namespace Base3\MessagingFoundation\Api;

use Base3\MessagingFoundation\Dto\Message;

interface IMessageService {

	/**
	 * Deliver a personal notification to the user's authorized, selected channels.
	 * @param Message $message Rendered content without recipients. Targets come from trusted services.
	 * @param int|string $userId Exact native User::$id within the host identity authority. Login, name and email are not identifiers here.
	 * @param bool $immediate Attempt delivery after committing the complete batch.
	 * @param int|null $notBefore Earliest queue time, ignored for immediate delivery.
	 * @return array<string,string> Queue IDs keyed by transport, empty for an explicit opt-out.
	 * @throws \RuntimeException On identity, configuration or persistence failure.
	 * Commits one batch and publishes one queued event per job. A queue ID does not imply receipt.
	 */
	public function notify(
		Message $message,
		int|string $userId,
		bool $immediate = false,
		?int $notBefore = null
	): array;

	public function enqueue(
		Message $message,
		string $transportName = '',
		int $priority = 100,
		?int $notBefore = null
	): string;

	public function sendNow(Message $message, string $transportName = ''): string;
}
