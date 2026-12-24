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
use Base3\MessagingFoundation\Dto\MessageDeliveryResult;
use Base3\MessagingFoundation\Dto\QueuedMessage;

interface IMessageDeliveryRepository {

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

	public function ensureStorage(): void;

	public function create(QueuedMessage $queuedMessage, Message $message): string;

	public function finish(string $deliveryId, MessageDeliveryResult $result): void;

	/**
	 * @return array{rows:array<int,array<string,mixed>>,total:int}
	 */
	public function page(array $request): array;

	/**
	 * @return array<string,mixed>|null
	 */
	public function detail(string $deliveryId): ?array;

	public function cleanup(int $retentionDays): int;
}
