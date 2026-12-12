<?php
/**
 * Abstract Option DTO
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Config\Options;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

/**
 * Base class for typed WordPress option DTOs.
 *
 * Provides ArrayAccess backwards-compatibility, round-trip array hydration/serialization,
 * and empty-state tracking while exposing strongly typed properties on subclasses.
 *
 * @see \Lumiere\Config\Settings_Service
 * @implements \ArrayAccess<string, mixed>
 * @phpstan-consistent-constructor
 */
abstract class Abstract_Options implements \ArrayAccess {

	/**
	 * Final constructor so static instantiation via from_array() is safe.
	 */
	final public function __construct() {}

	/**
	 * Tracks keys explicitly present during hydration or offsetSet().
	 *
	 * @var array<string, bool>
	 */
	protected array $set_keys = [];

	/**
	 * Stores dynamic or legacy keys not mapped to declared properties.
	 *
	 * @var array<string, mixed>
	 */
	protected array $extra = [];

	/**
	 * Hydrate a DTO instance from a WordPress option array.
	 *
	 * @param array<array-key, mixed> $data Raw option array from get_option().
	 * @return static
	 */
	public static function from_array( array $data ): static {
		/** @phpstan-ignore new.staticInAbstractClassStaticMethod */
		$instance = new static(); // @phan-suppress-current-line PhanTypeInstantiateAbstractStatic
		foreach ( $data as $key => $value ) {
			$instance->offsetSet( is_string( $key ) ? $key : (string) $key, $value );
		}
		return $instance;
	}

	/**
	 * Serialize the DTO back to an associative array for WordPress update_option().
	 *
	 * @return array<string, mixed>
	 */
	public function to_array(): array {
		$result = [];
		foreach ( get_object_vars( $this ) as $property => $value ) {
			if ( $property === 'set_keys' || $property === 'extra' ) {
				continue;
			}
			if ( isset( $this->set_keys[ $property ] ) || ( $value !== null && $value !== [] ) ) {
				$result[ $property ] = $value;
			}
		}
		foreach ( $this->extra as $key => $value ) {
			$result[ $key ] = $value;
		}
		return $result;
	}

	/**
	 * Check whether the option set is empty (no options stored yet).
	 *
	 * @return bool
	 */
	public function is_empty(): bool {
		return $this->to_array() === [];
	}

	/**
	 * Check whether an option key exists.
	 *
	 * @param mixed $offset Option key name.
	 * @return bool
	 */
	#[\Override]
	public function offsetExists( mixed $offset ): bool {
		if ( ! is_string( $offset ) ) {
			return false;
		}
		if ( $offset !== 'set_keys' && $offset !== 'extra' && property_exists( $this, $offset ) ) {
			/** @phpstan-ignore property.dynamicName */
			return isset( $this->$offset ) || isset( $this->set_keys[ $offset ] );
		}
		return array_key_exists( $offset, $this->extra );
	}

	/**
	 * Get an option value by key.
	 *
	 * @param mixed $offset Option key name.
	 * @return mixed
	 */
	#[\Override]
	public function offsetGet( mixed $offset ): mixed {
		if ( ! is_string( $offset ) ) {
			return null;
		}
		if ( $offset !== 'set_keys' && $offset !== 'extra' && property_exists( $this, $offset ) ) {
			/** @phpstan-ignore property.dynamicName */
			return $this->$offset;
		}
		return $this->extra[ $offset ] ?? null;
	}

	/**
	 * Set an option value by key.
	 *
	 * @param mixed $offset Option key name.
	 * @param mixed $value  Option value.
	 * @return void
	 */
	#[\Override]
	public function offsetSet( mixed $offset, mixed $value ): void {
		if ( ! is_string( $offset ) ) {
			return;
		}
		if ( $offset !== 'set_keys' && $offset !== 'extra' && property_exists( $this, $offset ) ) {
			$value = $this->normalize_value_for_property( $offset, $value );
			/** @phpstan-ignore property.dynamicName */
			$this->$offset = $value;
			$this->set_keys[ $offset ] = true;
			return;
		}
		$this->extra[ $offset ] = $value;
	}

	/**
	 * Coerce legacy WordPress option values (e.g. int/bool stored in wp_options) to match the declared property type.
	 *
	 * @param string $property Property name on the concrete DTO.
	 * @param mixed  $value    Raw value from wp_options or caller.
	 * @return mixed
	 */
	private function normalize_value_for_property( string $property, mixed $value ): mixed {
		$reflection = new \ReflectionProperty( $this, $property );
		$type = $reflection->getType();
		if ( ! $type instanceof \ReflectionNamedType ) {
			return $value;
		}
		$type_name = $type->getName();
		if ( $type_name === 'string' ) {
			if ( is_int( $value ) || is_float( $value ) ) {
				return (string) $value;
			}
			if ( is_bool( $value ) ) {
				return $value === true ? '1' : '0';
			}
			if ( $value !== null && ! is_string( $value ) ) {
				return null;
			}
		} elseif ( $type_name === 'array' && ! is_array( $value ) ) {
			return [];
		}
		return $value;
	}

	/**
	 * Unset an option key.
	 *
	 * @param mixed $offset Option key name.
	 * @return void
	 */
	#[\Override]
	public function offsetUnset( mixed $offset ): void {
		if ( ! is_string( $offset ) ) {
			return;
		}
		if ( $offset !== 'set_keys' && $offset !== 'extra' && property_exists( $this, $offset ) ) {
			unset( $this->set_keys[ $offset ] );
			/** @phpstan-ignore property.dynamicName */
			$current = $this->$offset;
			/** @phpstan-ignore property.dynamicName */
			$this->$offset = is_array( $current ) ? [] : null;
			return;
		}
		unset( $this->extra[ $offset ] );
	}
}
