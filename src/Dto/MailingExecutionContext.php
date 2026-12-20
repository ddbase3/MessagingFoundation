<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Dto;

use InvalidArgumentException;

/** Immutable trusted run context. The caller supplies the native recipient separately. */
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
		if ($runId === '' || $timestamp < 1 || trim($authority) === '' || !in_array($mode, ['regular','preview','test'], true)
			|| ($mode !== 'regular' && ($actorId === null || $actorId === ''))) {
			throw new InvalidArgumentException('Invalid mailing context.');
		}
	}
}
