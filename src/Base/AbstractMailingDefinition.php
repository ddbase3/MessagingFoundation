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

namespace Base3\MessagingFoundation\Base;

use Base3\MessagingFoundation\Api\IMailingDefinition;

/**
 * Default manual-only schedule and empty optional report configuration.
 */
abstract class AbstractMailingDefinition extends AbstractMessageTypeDefinition implements IMailingDefinition {
	public function getDefaultPolicy(): array {
		return ['policy' => 'manualonlyjobpolicy', 'data' => []];
	}

	public function getDefaultConfiguration(): array {
		return [];
	}

	public function getSchema(): array {
		return [];
	}

	public function getConfigurationSchema(): array {
		return [];
	}
}
