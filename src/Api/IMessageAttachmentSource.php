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
use Base3\MessagingFoundation\Dto\Message;

/**
 * ClassMap-discovered owner of a versioned, platform-viewable document.
 */
interface IMessageAttachmentSource extends IBase {

	/**
	 * Check the intended recipients and resolve a protected platform view.
	 * @param string $reference Opaque immutable document/version identifier.
	 * @param Message $message Original envelope including all intended recipients.
	 * @return string Absolute HTTPS URL without bearer credentials. The target
	 * must independently authorize every read, including after revocation.
	 * @throws \RuntimeException On missing document or unauthorized delivery.
	 * May read state. Must not generate bytes or send a message.
	 */
	public function viewUrl(string $reference, Message $message): string;

	/**
	 * Generate the same document version for a file-capable transport.
	 * @param string $reference Opaque version identifier.
	 * @param Message $message Original envelope. Recheck recipient access.
	 * @return string Binary contents. Must be stable across retries.
	 * @throws \RuntimeException On denial, expiration or generation failure.
	 * May read source data. Must not publish or persist temporary files.
	 */
	public function contents(string $reference, Message $message): string;
}
