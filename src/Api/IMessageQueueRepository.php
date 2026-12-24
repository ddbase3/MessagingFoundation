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
use Base3\MessagingFoundation\Dto\QueuedMessage;

interface IMessageQueueRepository {

	/**
	 * Erase all personal records for the exact authority-scoped owner key.
	 * Invoked only by the authorized account erasure operation in a coordinated
	 * database transaction after the host has stopped account activity.
	 * @param string $ownerKey Stable personal owner hash, not a delivery address.
	 * @return void
	 * @throws \Throwable On storage failure.
	 * Side effect: permanently deletes matching records and their dependent rows;
	 * absent records are valid, and technical messages must remain untouched.
	 */
	public function eraseForOwner(string $ownerKey): void;

	/**
	 * Atomically persist all transport jobs. Queue events follow successful persistence.
	 * @param array<string,Message> $messages One envelope per transport.
	 * @param int $priority Lower values are processed first.
	 * @param int|null $notBefore Unix timestamp or null for now.
	 * @return array<string,string> Transport to queue ID map. Empty input creates no jobs.
	 * @throws \RuntimeException On failure. No partial batch may be committed.
	 */
	public function insertBatch(array $messages, int $priority, ?int $notBefore): array;

	public function ensureStorage(): void;

	public function insert(Message $message, string $transportName, int $priority, ?int $notBefore): string;

	/**
	 * Claim due records exclusively. A competing claim or cancellation skips that record.
	 * @param int $limit Maximum batch size, clamped to 1..100.
	 * @param int $lockSeconds Requested processing lock, at least 60 seconds.
	 * @param string|null $queueId Only consider this specific ID when supplied.
	 * @return list<\Base3\MessagingFoundation\Dto\QueuedMessage> Claimed rows only.
	 * @throws \RuntimeException On storage failure. Moves claimed records to processing.
	 */
	public function claimNext(int $limit, int $lockSeconds, ?string $queueId = null): array;

	public function markSent(string $queueId): void;

	public function markFailed(string $queueId, string $errorMessage, int $retryDelaySeconds): void;

	public function cancel(string $queueId): void;

	/**
	 * @return array{rows:array<int,array<string,mixed>>,total:int}
	 */
	public function page(array $request): array;
}
