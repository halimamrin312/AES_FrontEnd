<?php

namespace App\Helpers;

class FileValidationHelper
{
    /**
     * Validate filename to prevent path traversal and ensure safe characters.
     * Only allows alphanumeric, underscore, and dash.
     *
     * @param string $filename
     * @return bool
     */
    public static function isValidFilename(string $filename): bool
    {
        // Allow dots strictly for extensions if needed, but stricter regex is better for user input ID
        // This regex allows alphanumeric, underscore, dash.
        return preg_match('/^[a-zA-Z0-9_\-]+$/', $filename);
    }

    /**
     * Validate filename including dot for extensions (e.g. file.csv)
     *
     * @param string $filename
     * @return bool
     */
    public static function isValidFilenameWithExtension(string $filename): bool
    {
         return preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename) && !str_contains($filename, '..');
    }
}
