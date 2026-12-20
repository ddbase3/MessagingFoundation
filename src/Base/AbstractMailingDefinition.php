<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Base;

use Base3\MessagingFoundation\Api\IMailingDefinition;

/** Default manual-only schedule and empty optional report configuration. */
abstract class AbstractMailingDefinition extends AbstractMessageTypeDefinition implements IMailingDefinition {
	public function getDefaultPolicy(): array {
		return ['policy' => 'manualonlyjobpolicy', 'data' => []];
	}

	public function getDefaultConfiguration(): array {
		return [];
	}

	public function getSchema(): array { return []; }

	public function getConfigurationSchema(): array {
		return [];
	}
}
