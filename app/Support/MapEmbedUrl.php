<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

final class MapEmbedUrl
{
    private const MAX_LENGTH = 10000;

    public static function resolve(?string $value): ?string
    {
        $input = trim($value ?? '');

        if ($input === '' || strlen($input) > self::MAX_LENGTH) {
            return null;
        }

        $url = filter_var($input, FILTER_VALIDATE_URL) !== false
            ? $input
            : self::extractIframeSource($input);

        if ($url === null || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url($url);

        if (
            ! is_array($parts)
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['port']) && $parts['port'] !== 443
        ) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        $allowedPath = in_array($host, ['google.com', 'www.google.com', 'maps.google.com'], true)
            ? $path === '/maps' || str_starts_with($path, '/maps/')
            : in_array($host, ['openstreetmap.org', 'www.openstreetmap.org'], true)
                && $path === '/export/embed.html';

        return $allowedPath ? $url : null;
    }

    private static function extractIframeSource(string $html): ?string
    {
        $previousErrorState = libxml_use_internal_errors(true);
        $document = new DOMDocument;

        try {
            if (! $document->loadHTML($html, LIBXML_NONET | LIBXML_HTML_NODEFDTD)) {
                return null;
            }

            $iframes = $document->getElementsByTagName('iframe');

            if ($iframes->length !== 1) {
                return null;
            }

            $iframe = $iframes->item(0);

            if (! $iframe instanceof DOMElement) {
                return null;
            }

            $source = trim($iframe->getAttribute('src'));

            return $source !== '' ? $source : null;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorState);
        }
    }
}
