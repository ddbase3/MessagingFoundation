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
 * Account lifecycle boundary for personal messaging data of the active authority.
 * The native host owns account deletion and its authorization.
 */
interface IMessageUserDataService {

	/**
	 * Permanently erase personal inbox entries, choices, verified targets,
	 * queued messages, delivery history and dependent delivery metadata.
	 * The authorized host account deletion operation MUST prevent new work and
	 * drain in-flight work for the account before invoking this method. Do not
	 * release its native ID for reuse until all account deletion steps succeed.
	 * @param int|string $userId Exact native User::$id within the active authority.
	 * @return void
	 * @throws \Throwable On invalid ID or storage failure. The host must stop
	 * deletion/reuse and retry after correcting the failure.
	 * Side effects: physical deletion, idempotent for absent records. No
	 * deletion of technical messages, source-owned documents or external copies.
	 */
	public function eraseUser(int|string $userId): void;
}
