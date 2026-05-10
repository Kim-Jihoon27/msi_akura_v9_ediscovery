<?php

namespace App\Helpers;

class NameHelper
{
    /**
     * Normalize a single name component.
     *
     * @param  string  $value  Raw input (may contain extra spaces, mixed case, etc.)
     * @return string          Cleaned, title‑cased version.
     */
    public static function normalize(string $value): string
    {
        // 1️⃣ Trim whitespace
        $value = trim($value);

        // 2️⃣ Lower‑case (Unicode aware)
        $value = mb_strtolower($value, 'UTF-8');

        // 3️⃣ Title case each word (Unicode aware)
        $value = mb_convert_case($value, MB_CASE_TITLE, 'UTF-8');

        // 4️⃣ Fix common name prefixes: Mc, Mac, O’, etc.
        //    Example: "mcdonald" → "McDonald", "o'neil" → "O'Neil"
        $value = preg_replace_callback(
            '/\b(Mc|Mac|O\')([a-z])/i',
            fn($m) => $m[1] . strtoupper($m[2]),
            $value
        );

        // 5️⃣ Fix common Roman‑numeric suffixes when they appear as a separate part
        //    (e.g., "ii", "iii", "iv") → uppercase ("II", "III", "IV")
        $value = preg_replace_callback(
            '/\b(ii|iii|iv|v|vi|vii|viii|ix|x)\b/i',
            fn($m) => strtoupper($m[1]),
            $value
        );

        return $value;
    }
}