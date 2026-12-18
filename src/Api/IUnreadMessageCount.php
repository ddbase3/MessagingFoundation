<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Api;

/** Read-only badge count scoped to the current signed-in account. */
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
