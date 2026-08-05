<?php
/**
 * Which of the two marks to render.
 *
 * The site leads with the firm's existing wordmark so it reads as familiar.
 * Appending ?logo=offer to any URL switches to the proposed mark and remembers
 * it in a cookie, so you can click through the whole site after flipping it.
 * ?logo=original switches back. Nothing about this is visible on the page.
 */

/**
 * Resolve the active logo variant.
 *
 * Precedence: ?logo=<key> (also persisted) > cookie > config default.
 * Anything that is not a known registry key falls back to the default, so an
 * unknown, malformed, or hostile value can never reach the markup — only the
 * key we matched is ever returned.
 *
 * @param array $cfg Site config, providing 'logo' and 'logos'.
 * @return array The chosen variant's definition plus its 'key'.
 */
function edv_active_logo(array $cfg): array
{
    $variants = $cfg['logos'];
    $active   = $cfg['logo'];

    $requested = $_GET['logo'] ?? null;
    if (is_string($requested) && isset($variants[$requested])) {
        $active = $requested;
        // Guarded so that if output ever starts before this runs, the toggle
        // quietly degrades to this-request-only instead of printing a
        // "headers already sent" warning across the top of the page.
        if (!headers_sent()) {
            setcookie('edv_logo', $active, [
                'expires'  => time() + 60 * 60 * 24 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    } else {
        $cookie = $_COOKIE['edv_logo'] ?? null;
        if (is_string($cookie) && isset($variants[$cookie])) {
            $active = $cookie;
        }
    }

    return ['key' => $active] + $variants[$active];
}
