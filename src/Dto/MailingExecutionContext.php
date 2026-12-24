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
 * Immutable trusted run context. The caller supplies the native recipient separately.
 */
final class MailingExecutionContext {
	/**
	 * @param string $runId Unique run identifier, stable across interrupted regular executions
	 * @param int $timestamp Report instant in Unix seconds
	 * @param string $mode regular, preview or test
	 * @param string $authority Native identity authority
	 * @param string|null $actorId Trusted viewing/sending native account for preview/test; null for worker
	 * @throws InvalidArgumentException On malformed context. No side effects.
	 */
	public function __construct(
		public readonly string $runId,
		public readonly int $timestamp,
		public readonly string $mode,
		public readonly string $authority,
		public readonly ?string $actorId = null
	) {
		if ($runId === '' || $timestamp < 1 || trim($authority) === '' || !in_array(
			$mode,
			[
				'regular',
				'preview',
				'test'
			],
			true
		)
			|| ($mode !== 'regular' && ($actorId === null || $actorId === ''))) {
			throw new InvalidArgumentException('Invalid mailing context.');
		}
	}
}
