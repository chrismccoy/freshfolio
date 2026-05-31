<?php
/**
 * Per-IP rate-limit helpers shared by public REST endpoints.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Object-cache group used by every rate-limit counter.
 */
const FRESHFOLIO_RATE_LIMIT_GROUP = 'freshfolio_rate';

/**
 * Transient holding every bucket when no persistent object cache is available.
 */
const FRESHFOLIO_RATE_LIMIT_TRANSIENT = 'freshfolio_rate_buckets';

/**
 * Maximum buckets retained in the transient fallback.
 */
const FRESHFOLIO_RATE_LIMIT_MAX_BUCKETS = 200;

/**
 * Collapse a client IP to its `/24` (IPv4) or `/64` (IPv6) bucket.
 */
function freshfolio_rate_limit_normalize_ip( $ip ) {
	$ip = (string) $ip;
	if ( '' === $ip ) {
		return '';
	}

	if ( false !== strpos( $ip, ':' ) ) {
		$parts = explode( ':', $ip );
		return implode( ':', array_slice( $parts, 0, 4 ) );
	}

	$parts = explode( '.', $ip );
	if ( 4 === count( $parts ) ) {
		$parts[3] = '0';
		return implode( '.', $parts );
	}

	return $ip;
}

/**
 * Resolve the remote IP for the current request.
 */
function freshfolio_rate_limit_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] )
		? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] )
		: '';

	/**
	 * Filters the client IP used to build rate-limit buckets.
	 */
	$ip = (string) apply_filters( 'freshfolio_rate_limit_client_ip', $ip );

	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}

/**
 * Record a hit and decide whether it is over the limit.
 */
function freshfolio_rate_limit_hit( $prefix, $window, $max ) {
	$bucket = freshfolio_rate_limit_normalize_ip( freshfolio_rate_limit_client_ip() );
	$key    = 'freshfolio_' . sanitize_key( $prefix ) . md5( $bucket );
	$window = max( 1, (int) $window );
	$max    = max( 1, (int) $max );

	return wp_using_ext_object_cache()
		? freshfolio_rate_limit_hit_object_cache( $key, $window, $max )
		: freshfolio_rate_limit_hit_transient( $key, $window, $max );
}

/**
 * Object-cache path: one entry per bucket.
 */
function freshfolio_rate_limit_hit_object_cache( $key, $window, $max ) {
	$now   = time();
	$entry = wp_cache_get( $key, FRESHFOLIO_RATE_LIMIT_GROUP );

	$hits    = ( is_array( $entry ) && isset( $entry['n'] ) ) ? (int) $entry['n'] : 0;
	$expires = ( is_array( $entry ) && isset( $entry['x'] ) ) ? (int) $entry['x'] : 0;

	if ( $expires <= $now ) {
		$hits    = 0;
		$expires = $now + $window;
	}

	if ( $hits >= $max ) {
		return false;
	}

	wp_cache_set(
		$key,
		[ 'n' => $hits + 1, 'x' => $expires ],
		FRESHFOLIO_RATE_LIMIT_GROUP,
		max( 1, $expires - $now )
	);

	return true;
}

/**
 * Fallback path: every bucket shares one bounded, self-pruning transient.
 */
function freshfolio_rate_limit_hit_transient( $key, $window, $max ) {
	$now     = time();
	$buckets = get_transient( FRESHFOLIO_RATE_LIMIT_TRANSIENT );
	if ( ! is_array( $buckets ) ) {
		$buckets = [];
	}

	foreach ( $buckets as $bucket_key => $row ) {
		if ( ! is_array( $row ) || ! isset( $row['x'] ) || (int) $row['x'] <= $now ) {
			unset( $buckets[ $bucket_key ] );
		}
	}

	$hits    = isset( $buckets[ $key ]['n'] ) ? (int) $buckets[ $key ]['n'] : 0;
	$expires = isset( $buckets[ $key ]['x'] ) ? (int) $buckets[ $key ]['x'] : $now + $window;

	if ( $hits >= $max ) {
		return false;
	}

	$entry           = [ 'n' => $hits + 1, 'x' => $expires ];
	$buckets[ $key ] = $entry;

	if ( count( $buckets ) > FRESHFOLIO_RATE_LIMIT_MAX_BUCKETS ) {
		uasort(
			$buckets,
			static function ( $a, $b ) {
				return (int) $a['x'] <=> (int) $b['x'];
			}
		);
		$buckets = array_slice( $buckets, -FRESHFOLIO_RATE_LIMIT_MAX_BUCKETS, null, true );
		if ( ! isset( $buckets[ $key ] ) ) {
			$buckets[ $key ] = $entry;
		}
	}

	set_transient( FRESHFOLIO_RATE_LIMIT_TRANSIENT, $buckets, HOUR_IN_SECONDS );

	return true;
}
