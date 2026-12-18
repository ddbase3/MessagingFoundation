<?php declare(strict_types=1);

namespace Base3\MessagingFoundation\Base;

use Base3\CoreFoundation\Settings\Base\AbstractFixedSettingsDefinition;
use Base3\MessagingFoundation\Api\IMessageTypeDefinition;

abstract class AbstractMessageTypeDefinition extends AbstractFixedSettingsDefinition implements IMessageTypeDefinition {

	public static function getName(): string {
		return strtolower((new \ReflectionClass(static::class))->getShortName());
	}

	public function getDefaultSettings(): array {
		return ['enabled' => true, 'default_transport' => ''];
	}
}
