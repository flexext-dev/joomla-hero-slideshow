<?php
/**
 * @package     FlexExt.HeroSlider
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\HeroSlider\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;

class HeroSliderHelper
{
    /**
     * Normalize slide subform entries into clean renderable records.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSlides(Registry $params): array
    {
        $raw = $params->get('slides');
        if (is_object($raw)) {
            $raw = get_object_vars($raw);
        }

        if (!is_array($raw) || empty($raw)) {
            return [];
        }

        $slides = [];
        foreach ($raw as $entry) {
            if (is_object($entry)) {
                $entry = get_object_vars($entry);
            }
            if (!is_array($entry)) {
                continue;
            }

            $rawImg   = trim((string) ($entry['image'] ?? ''));
            $title    = trim((string) ($entry['title'] ?? ''));
            $subtitle = trim((string) ($entry['subtitle'] ?? ''));

            if ($rawImg === '' && $title === '' && $subtitle === '') {
                continue;
            }

            $imgSrc = '';
            if ($rawImg !== '') {
                $clean  = HTMLHelper::_('cleanImageURL', $rawImg);
                $relUrl = is_object($clean) && isset($clean->url) ? (string) $clean->url : $rawImg;
                if (preg_match('#^https?://#i', $relUrl)) {
                    $imgSrc = $relUrl;
                } else {
                    $imgSrc = rtrim(Uri::root(true), '/') . '/' . ltrim($relUrl, '/');
                }
            }

            $ctaUrl = trim((string) ($entry['cta_url'] ?? ''));
            if ($ctaUrl !== '' && !preg_match('#^(https?://|/|index\.php)#i', $ctaUrl)) {
                $ctaUrl = '';
            }

            $slides[] = [
                'image'       => $imgSrc,
                'alt'         => trim((string) ($entry['alt'] ?? '')) ?: $title,
                'title'       => $title,
                'subtitle'    => $subtitle,
                'cta_label'   => trim((string) ($entry['cta_label'] ?? '')),
                'cta_url'     => $ctaUrl,
                'cta_new_tab' => (int) ($entry['cta_new_tab'] ?? 0) === 1,
            ];
        }

        return $slides;
    }
}
