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

namespace Base3\MessagingFoundation\Event;

final class MessageFailedEvent {

	public function __construct(
		private readonly string $queueId,
		private readonly string $deliveryId,
		private readonly string $errorMessage
	) {}

	public function getQueueId(): string {
		return $this->queueId;
	}

	public function getDeliveryId(): string {
		return $this->deliveryId;
	}

	public function getErrorMessage(): string {
		return $this->errorMessage;
	}
}
