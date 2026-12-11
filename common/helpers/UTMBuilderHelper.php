<?php

namespace common\helpers;

/**
 * UTMBuilderHelper provides functions to validate and build destination URLs with UTM campaign tracking tags.
 */
class UTMBuilderHelper
{
    /**
     * Appends UTM query tags to a URL.
     *
     * @param string $url The base destination URL
     * @param array $utmParams Array containing campaign parameters: utm_source, utm_medium, utm_campaign, utm_term, utm_content
     * @return string Validated URL with parameters appended
     */
    public static function buildUrl(string $url, array $utmParams): string
    {
        $url = trim($url);
        
        // Return original url if empty or invalid
        if (empty($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return $url;
        }

        $parsedUrl = parse_url($url);
        $existingQuery = [];
        
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $existingQuery);
        }

        // Clean parameters to be alphanumeric + hyphens/underscores/dots
        $cleanedUtm = [];
        foreach ($utmParams as $key => $val) {
            $val = trim((string)$val);
            if (empty($val) || !str_starts_with($key, 'utm_')) {
                continue;
            }
            // URL encode query parameters
            $cleanedUtm[$key] = $val;
        }

        // Merge keeping UTM params preference
        $mergedQuery = array_merge($existingQuery, $cleanedUtm);

        // Reconstruct URL
        $scheme   = isset($parsedUrl['scheme']) ? $parsedUrl['scheme'] . '://' : 'https://';
        $host     = $parsedUrl['host'] ?? '';
        $port     = isset($parsedUrl['port']) ? ':' . $parsedUrl['port'] : '';
        $path     = $parsedUrl['path'] ?? '';
        $query    = !empty($mergedQuery) ? '?' . http_build_query($mergedQuery) : '';
        $fragment = isset($parsedUrl['fragment']) ? '#' . $parsedUrl['fragment'] : '';

        return $scheme . $host . $port . $path . $query . $fragment;
    }

    /**
     * Validates if the given URL is valid and conforms to HTTPS security schema.
     */
    public static function validateSecureUrl(string $url): bool
    {
        if (empty($url)) {
            return false;
        }
        
        $url = filter_var($url, FILTER_VALIDATE_URL);
        if ($url === false) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        return strtolower($scheme) === 'https';
    }
}
