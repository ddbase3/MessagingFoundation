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

use Base3\CoreFoundation\Api\IBase;
use Base3\CoreFoundation\Api\ISchemaProvider;
use Base3\MessagingFoundation\Dto\Message;
use Base3\MessagingFoundation\Dto\MessageDeliveryResult;

interface IMessageTransport extends IBase, ISchemaProvider {

	/**
	 * @return string Personal destination kind: user, email, phone, chat or empty for technical transports.
	 * Deterministic and side-effect free. No address or provider configuration is exposed.
	 */
	public function personalDestination(): string;

	public function getLabel(): string;

	public function getSettingsSummary(array $settings = []): string;

	/**
	 * @return bool Whether native file attachments are accepted in send().
	 * Deterministic. No I/O or side effects. False selects protected links for sources.
	 */
	public function acceptsFiles(): bool;

	public function supports(Message $message, array $settings = []): bool;

	public function send(Message $message, array $settings = []): MessageDeliveryResult;
}
