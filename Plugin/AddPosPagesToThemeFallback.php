<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatPos\Plugin;

use Hyva\ThemeFallback\Config\ThemeFallback;

/**
 * Renders the POS cashier pages with the Hyvä theme fallback (Luma by default).
 *
 * The POS terminal is a full-screen cashier application built on RequireJS and jQuery. Like
 * Hyvä's own Luma checkout, it runs unchanged in the fallback theme, so its pages are added to
 * the fallback URL list in addition to the ones configured by the merchant.
 */
class AddPosPagesToThemeFallback
{
    /**
     * POS pages that render HTML (route/controller); the other POS actions return JSON.
     */
    private const POS_PAGES = [
        'pos/login',
        'pos/terminal',
        'pos/checkout',
    ];

    /**
     * Append the POS pages to the configured fallback URL list.
     *
     * @param ThemeFallback $subject
     * @param array $result
     * @return array
     */
    public function afterGetListPartOfUrl(ThemeFallback $subject, array $result): array
    {
        foreach (self::POS_PAGES as $page) {
            if (!in_array($page, $result, true)) {
                $result[] = $page;
            }
        }

        return $result;
    }
}
