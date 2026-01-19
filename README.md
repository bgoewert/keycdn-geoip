# KeyCDN IP Location Finder

Geolocation by IP address using KeyCDN's IP Location Finder API.

**Note:** This service is rate limited to 3 requests per second.

## Installation

```bash
composer require bgoewert/keycdn-ip-location
```

## Usage

```php
use BGoewert\KeyCdnIpLocation\IpLocationFinder;

// Get the singleton instance
$finder = IpLocationFinder::getInstance();

// Get geolocation data
$geo = $finder->get('8.8.8.8', true);

// Or use static helpers
$country = IpLocationFinder::getCountry('8.8.8.8');
$city = IpLocationFinder::getCity('8.8.8.8');
$timezone = IpLocationFinder::getTimezone('8.8.8.8');
```

## Available Methods

- `getContinent($ip)` - Get continent name
- `getContinentCode($ip)` - Get continent code
- `getCountry($ip)` - Get country name
- `getCountryCode($ip)` - Get country code
- `getRegion($ip)` - Get region/state name
- `getRegionCode($ip)` - Get region/state code
- `getCity($ip)` - Get city name
- `getMetroCode($ip)` - Get metro code
- `getPostalCode($ip)` - Get postal/zip code
- `getLatitude($ip)` - Get latitude
- `getLongitude($ip)` - Get longitude
- `getTimezone($ip)` - Get timezone
- `getDatetime($ip)` - Get datetime
- `getISP($ip)` - Get ISP name
- `getASN($ip)` - Get ASN number

## Requirements

- PHP >= 7.4
- cURL extension

## API Reference

This library uses the [KeyCDN Geo Tool API](https://tools.keycdn.com/geo).

## License

MIT License - see LICENSE file for details

## Author

Brennan Goewert <bgoewert@seilerinst.com>
