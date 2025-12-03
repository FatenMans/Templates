<?php defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * Load the shared language definition file (menuLanguages.json) and return sanitized entries.
 *
 * @return array<int,array{code:string,label:string}>
 */
function am_get_language_definitions(): array {
    static $definitions;

    if ($definitions !== null) {
        return $definitions;
    }

    $definitions = [
        ['code' => 'fr', 'label' => 'Francais'],
        ['code' => 'en', 'label' => 'English'],
        ['code' => 'ar', 'label' => 'Arabic']
    ];

    $languageConfigFile = AM_BASE_DIR . AM_DIR_SHARED . '/menuLanguages.json';

    if (!is_readable($languageConfigFile)) {
        return $definitions;
    }

    $data = json_decode(file_get_contents($languageConfigFile), true);

    if (!is_array($data)) {
        return $definitions;
    }

    $filtered = [];

    foreach ($data as $entry) {
        if (isset($entry['code']) && isset($entry['label'])) {
            $code = trim((string) $entry['code']);
            $label = (string) $entry['label'];

            if ($code === '') {
                continue;
            }

            $filtered[] = [
                'code' => $code,
                'label' => $label
            ];
        }
    }

    if (!empty($filtered)) {
        $definitions = $filtered;
    }

    return $definitions;
}

/**
 * Determine the current language code based on query parameter and available definitions.
 *
 * @param string|null $requested
 * @return string
 */
function am_get_current_language(?string $requested = null): string {
    $definitions = am_get_language_definitions();
    $languageCodes = array_column($definitions, 'code');
    $default = $languageCodes[0] ?? 'fr';

    $requested = $requested ?: ($_GET['lang'] ?? null);

    if ($requested && in_array($requested, $languageCodes, true)) {
        return $requested;
    }

    return $default;
}

/**
 * Load the translation strings for a specific language code.
 *
 * @param string $code
 * @return array<string,mixed>
 */
function am_load_language_strings(string $code): array {
    static $cache = [];

    if (isset($cache[$code])) {
        return $cache[$code];
    }

    $safeCode = preg_replace('/[^a-z0-9_-]/i', '', $code);
    $languageFile = AM_BASE_DIR . AM_DIR_SHARED . "/languages/{$safeCode}.json";
    $strings = [];

    if (is_readable($languageFile)) {
        $decoded = json_decode(file_get_contents($languageFile), true);
        if (is_array($decoded)) {
            $strings = $decoded;
        }
    }

    $cache[$code] = $strings;

    return $strings;
}

/**
 * Retrieve a translation for a nested key with fallback to default strings.
 *
 * @param string $key Dot-notated key, e.g. 'menu.filters.all'
 * @param array<string,mixed> $primary
 * @param array<string,mixed> $fallback
 * @return string
 */
function am_translate(string $key, array $primary, array $fallback = []): string {
    $value = am_get_nested_value($primary, $key);

    if ($value !== null && $value !== '') {
        return (string) $value;
    }

    $value = am_get_nested_value($fallback, $key);

    if ($value !== null) {
        return (string) $value;
    }

    return $key;
}

/**
 * Helper to fetch nested values from arrays using dot notation.
 *
 * @param array|string $data
 * @param string $path
 * @return mixed
 */
function am_get_nested_value($data, string $path) {
    if ($data === null) {
        return null;
    }

    if (!is_array($data)) {
        return $data;
    }

    $segments = explode('.', $path);
    $value = $data;

    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return null;
        }

        $value = $value[$segment];
    }

    return $value;
}
