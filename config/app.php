<?php

if (!function_exists('app_env')) {
    function app_env($key, $default = null)
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }

        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }

        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $default;
    }
}

if (!function_exists('app_groq_api_key')) {
    function app_groq_api_key()
    {
        return (string) app_env('GROQ_API_KEY', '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');
    }
}
