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

/**
 * Read-only badge count scoped to the current signed-in account.
 */
interface IUnreadMessageCount {

	/**
	 * Count unread, unarchived inbox messages for the authenticated actor.
	 * Implementations must verify inbox access on every call. No caller-supplied
	 * identity, message bodies, mutable state or cross-request cache is involved.
	 *
	 * @return int Nonnegative unread count, including zero for an empty inbox.
	 * @throws \RuntimeException If the identity, access or storage is unavailable.
	 */
	public function unread(): int;
}
