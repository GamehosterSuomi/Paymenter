@php
    $themeDefinition = require base_path('themes/gamehoster/theme.php');
    $palette = ['light' => [], 'dark' => []];

    // Keep the HSL channels expected by Paymenter and extension styles.
    $channels = static function ($value): ?string {
        if (!is_string($value)) {
            return null;
        }

        $number = '[+-]?(?:\d+(?:\.\d+)?|\.\d+)';

        if (preg_match('/^\s*(?:hsl\()?\s*(' . $number . ')[,\s]+(' . $number . '%)[,\s]+(' . $number . '%)\s*\)?\s*$/iD', $value, $match)) {
            return implode(' ', array_slice($match, 1));
        }

        try {
            $hsl = \Spatie\Color\Factory::fromString(trim($value))->toHsl();

            return sprintf('%.6F %.6F%% %.6F%%', $hsl->hue(), $hsl->saturation(), $hsl->lightness());
        } catch (\Spatie\Color\Exceptions\InvalidColorValue) {
            return null;
        }
    };

    foreach ($themeDefinition['settings'] as $setting) {
        if ($setting['type'] !== 'color') {
            continue;
        }

        $key = $setting['name'];
        $default = $setting['default'];
        $dark = str_starts_with($key, 'dark-');
        $palette[$dark ? 'dark' : 'light'][$dark ? substr($key, 5) : $key] = $channels(theme($key, $default)) ?? $channels($default);
    }
@endphp

<style>
    :root {
        @foreach ($palette['light'] as $token => $value)
        --color-{{ $token }}: {{ $value }};
        @endforeach
        --color-success: 152 58% 27%;
        --color-error: 355 68% 39%;
        --color-warning: 32 91% 29%;
        --color-info: 216 64% 38%;
        --color-inactive: 222 15% 39%;
    }

    .dark {
        @foreach ($palette['dark'] as $token => $value)
        --color-{{ $token }}: {{ $value }};
        @endforeach
        --color-success: 151 52% 69%;
        --color-error: 355 88% 78%;
        --color-warning: 39 85% 72%;
        --color-info: 212 85% 77%;
        --color-inactive: 221 18% 68%;
    }
</style>
