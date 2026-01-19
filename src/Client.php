<?php
/**
 * KeyCDN IP Location API Client.
 * This service is rate limited to 3r/s.
 *
 * @see https://tools.keycdn.com/geo
 * @link https://gist.github.com/bgoewert/e5dd753d5a127cafb1fc51741133821d
 * @author Brennan Goewert
 * @version 1.0.0
 * @license MIT
 * @package BGoewert\KeyCDNGeoIP
 */

/*
MIT License

Copyright (c) 2024 Brennan Goewert

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
*/

namespace BGoewert\KeyCDNGeoIP;

use Exception;

class Client {

	private static $instance = null;
	private $api_url         = 'https://tools.keycdn.com/geo.json?host=';
	protected $geo           = null;

	private function __construct() {}

	public static function getInstance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function log( $type, $message ) {
		$message = __NAMESPACE__ . '\\' . __CLASS__ . '::' . __METHOD__ . ' ' . $message;

		switch ( $type ) {
			case 'error':
				trigger_error( $message, E_USER_ERROR );
				break;

			case 'warning':
				trigger_error( $message, E_USER_WARNING );
				break;

			case 'notice':
				trigger_error( $message, E_USER_NOTICE );
				break;

			default:
				trigger_error( $message, E_USER_NOTICE );
				break;
		}
	}

	public function get( $ip, $return = false ) {
		$url       = $this->api_url . $ip;
		$useragent = 'keycdn-tools:https://' . $_SERVER['HTTP_HOST'];
		$curl      = curl_init( $url );
		curl_setopt( $curl, CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $curl, CURLOPT_USERAGENT, $useragent );
		$response = curl_exec( $curl );

		if ( curl_errno( $curl ) ) {
			$err = curl_error( $curl );
			// $this->log('error', $err);
			curl_close( $curl ); // Deprecated in PHP 8.5.0; kept for compatibility with older PHP versions
			if ( $return ) {
				return new Exception( $err . '; URL: ' . $url . '; UserAgent: ' . $useragent );
			}
		}

		curl_close( $curl ); // Deprecated in PHP 8.5.0; kept for compatibility with older PHP versions
		$data      = json_decode( $response, true );
		$this->geo = $data['data']['geo'] ?? null;
		if ( $return ) {
			return $this->geo;
		}
	}

	public static function getContinent( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['continent_name'] ?? null;
	}

	public static function getContinentCode( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['continent_code'] ?? null;
	}

	public static function getCountry( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['country_name'] ?? null;
	}

	public static function getCountryCode( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['country_code'] ?? null;
	}

	public static function getRegion( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['region_name'] ?? null;
	}

	public static function getRegionCode( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['region_code'] ?? null;
	}

	public static function getCity( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['city'] ?? null;
	}

	public static function getMetroCode( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['metro_code'] ?? null;
	}

	public static function getPostalCode( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['postal_code'] ?? null;
	}

	public static function getLatitude( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['latitude'] ?? null;
	}

	public static function getLongitude( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['longitude'] ?? null;
	}

	public static function getTimezone( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['timezone'] ?? null;
	}

	public static function getDatetime( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['datetime'] ?? null;
	}

	public static function getISP( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['isp'] ?? null;
	}

	public static function getASN( $ip ) {
		$self = self::getInstance();
		$geo  = $self->geo ?? $self->get( $ip, true );
		return $geo['asn'] ?? null;
	}
}
