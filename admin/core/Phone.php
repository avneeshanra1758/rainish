<?php
/**
 * Normalize Indian mobile for display / tel / WhatsApp.
 */
function admin_digits(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

/**
 * Returns [display, tel_link, wa_number_with_91, wa_url]
 */
function admin_normalize_phone(string $raw, bool $forWhatsApp = false): array
{
    $digits = admin_digits($raw);
    if ($digits === '') {
        return ['', '', '', ''];
    }

    /* Strip leading 0 / 91 / 091 for local 10-digit */
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        $local = substr($digits, 2);
    } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        $local = substr($digits, 1);
    } else {
        $local = $digits;
    }

    /* Keep last 10 digits if longer junk */
    if (strlen($local) > 10) {
        $local = substr($local, -10);
    }

    $display = $local;
    $tel = $local !== '' ? 'tel:+91' . $local : '';
    $waNum = $local !== '' ? '91' . $local : '';
    $waUrl = $waNum !== '' ? 'https://wa.me/' . $waNum : '';

    return [$display, $tel, $waNum, $waUrl];
}
