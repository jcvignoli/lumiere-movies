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

use ReflectionProperty;
use ReflectionNamedType;

/**
 * Base class for typed WordPress option DTOs.
 *
 * Provides round-trip array hydration/serialization, dynamic key accessors,
 * and empty-state tracking while exposing strongly typed properties on subclasses.
 *
 * @see \Lumiere\Config\Settings_Service
 * @phpstan-consistent-constructor
 * @psalm-consistent-constructor
 */
abstract class Abstract_Options {

	/**
	 * Tracks keys explicitly present during hydration or set().
	 *
	 * @var array<string, bool>
	 */
	protected array $set_keys = [];

	/**
	 * Stores dynamic or legacy keys not mapped to declared properties.
	 *
	 * @var array<string, string|int|float|bool|array<array-key, mixed>|null>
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
			if ( ! is_scalar( $value ) && ! is_array( $value ) && $value !== null ) {
				$value = null;
			}
			$instance->set( is_string( $key ) ? $key : (string) $key, $value );
		}
		return $instance;
	}

	/**
	 * Serialize the DTO back to an associative array for WordPress update_option().
	 *
	 * @return array<string, string|int|float|bool|array<array-key, mixed>|null>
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
	 * @param string $key Option key name.
	 * @return bool
	 */
	public function has( string $key ): bool {
		if ( $key !== 'set_keys' && $key !== 'extra' && property_exists( $this, $key ) ) {
			$vars = get_object_vars( $this );
			return isset( $vars[ $key ] ) || isset( $this->set_keys[ $key ] );
		}
		return array_key_exists( $key, $this->extra );
	}

	/**
	 * Get an option value by key.
	 *
	 * @param string $key Option key name.
	 * @return string|int|float|bool|array<array-key, mixed>|null
	 */
	public function get( string $key ): string|int|float|bool|array|null {
		if ( $key !== 'set_keys' && $key !== 'extra' && property_exists( $this, $key ) ) {
			$vars  = get_object_vars( $this );
			$value = $vars[ $key ] ?? null;
			return is_scalar( $value ) || is_array( $value ) ? $value : null;
		}
		return $this->extra[ $key ] ?? null;
	}

	/**
	 * Set an option value by key.
	 *
	 * @param string                                             $key   Option key name.
	 * @param string|int|float|bool|array<array-key, mixed>|null $value Option value.
	 * @return void
	 */
	public function set( string $key, string|int|float|bool|array|null $value ): void {
		if ( $key !== 'set_keys' && $key !== 'extra' && property_exists( $this, $key ) ) {
			$reflection = new ReflectionProperty( $this, $key );
			$value      = $this->normalize_value_for_property( $reflection, $value );
			$reflection->setValue( $this, $value );
			$this->set_keys[ $key ] = true;
			return;
		}
		$this->extra[ $key ] = $value;
	}

	/**
	 * Coerce legacy WordPress option values (e.g. int/bool stored in wp_options) to match the declared property type.
	 *
	 * @param ReflectionProperty                                 $reflection Reflection of the target property on the concrete DTO.
	 * @param string|int|float|bool|array<array-key, mixed>|null $value      Raw value from wp_options or caller.
	 * @return string|int|float|bool|array<array-key, mixed>|null
	 */
	private function normalize_value_for_property( ReflectionProperty $reflection, string|int|float|bool|array|null $value ): string|int|float|bool|array|null {
		$type = $reflection->getType();
		if ( ! $type instanceof ReflectionNamedType ) {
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
	 * @param string $key Option key name.
	 * @return void
	 */
	public function remove( string $key ): void {
		if ( $key !== 'set_keys' && $key !== 'extra' && property_exists( $this, $key ) ) {
			unset( $this->set_keys[ $key ] );
			$reflection = new ReflectionProperty( $this, $key );
			$current    = $reflection->isInitialized( $this ) ? $reflection->getValue( $this ) : null;
			$reflection->setValue( $this, is_array( $current ) ? [] : null );
			return;
		}
		unset( $this->extra[ $key ] );
	}
}
