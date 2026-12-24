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

use Base3\CoreFoundation\Api\ISchemaProvider;
use Base3\CoreFoundation\Settings\Api\IFixedSettingsDefinition;

/**
 * Code-owned template. All getters are deterministic, read-only and independent of the current user.
 */
interface IMessageTypeDefinition extends IFixedSettingsDefinition, ISchemaProvider {

	/**
	 * @return string Stable unique domain ID, independent of the ClassMap name.
	 */
	public static function getId(): string;

	/**
	 * @return string Immutable non-empty identity label.
	 */
	public function getLabel(): string;

	/**
	 * @return string Description of the producing event.
	 */
	public function getDescription(): string;

	/**
	 * @return array{enabled:bool,default_transport:string} Editable defaults.
	 */
	public function getDefaultSettings(): array;

	/**
	 * @return array<string,array{subject:string,body_text:string,body_html:string,fallback_flag:bool}> Unique lowercase locales with one default.
	 */
	public function getDefaultVariants(): array;

	/**
	 * @return list<array<string,mixed>> Placeholder descriptions for editors.
	 */
	public function getPlaceholders(): array;
}
