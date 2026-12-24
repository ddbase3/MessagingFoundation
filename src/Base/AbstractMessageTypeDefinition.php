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
