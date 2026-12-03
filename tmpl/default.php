<?php
/**
 * @package     FlexExt.HeroSlider
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

if (empty($slides)) {
    return;
}

$wa = $app->getDocument()->getWebAssetManager();
$wa->registerAndUseStyle(
    'mod_flexext_heroslider.style',
    Uri::root(true) . '/media/mod_flexext_heroslider/css/heroslider.css',
    [],
    ['version' => '1.0.0']
);
$wa->registerAndUseScript(
    'mod_flexext_heroslider.script',
    Uri::root(true) . '/media/mod_flexext_heroslider/js/heroslider.js',
    [],
    ['defer' => true, 'version' => '1.0.0']
);

$rootId      = 'flx-heroslider-' . (int) $moduleId;
$totalSlides = count($slides);
$ariaLabel   = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_ARIA_CAROUSEL'), ENT_QUOTES, 'UTF-8');
$prevAria    = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_ARIA_PREV'), ENT_QUOTES, 'UTF-8');
$nextAria    = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_ARIA_NEXT'), ENT_QUOTES, 'UTF-8');
$pauseLabel  = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_PAUSE'), ENT_QUOTES, 'UTF-8');
$playLabel   = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_PLAY'), ENT_QUOTES, 'UTF-8');
$slideOfTpl  = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_ARIA_SLIDE_OF'), ENT_QUOTES, 'UTF-8');
?>
<section
    id="<?php echo $rootId; ?>"
    class="flx-hs flx-hs-h-<?php echo (int) $sliderHeight; ?> flx-hs-tr-<?php echo htmlspecialchars((string) $transition, ENT_QUOTES, 'UTF-8'); ?>"
    data-flx-heroslider="1"
    data-flx-autoplay="<?php echo ($autoplay && $totalSlides > 1) ? '1' : '0'; ?>"
    data-flx-interval="<?php echo (int) $interval; ?>"
    data-flx-theme="<?php echo htmlspecialchars((string) $themeMode, ENT_QUOTES, 'UTF-8'); ?>"
    data-label-pause="<?php echo $pauseLabel; ?>"
    data-label-play="<?php echo $playLabel; ?>"
    aria-roledescription="carousel"
    aria-label="<?php echo $ariaLabel; ?>"
>
    <div class="flx-hs-viewport" data-flx-hs-viewport="1">
        <div class="flx-hs-track" data-flx-hs-track="1" aria-live="off">
            <?php foreach ($slides as $idx => $slide) :
                $isActive  = ($idx === 0);
                $titleSafe = htmlspecialchars((string) $slide['title'], ENT_QUOTES, 'UTF-8');
                $subSafe   = htmlspecialchars((string) $slide['subtitle'], ENT_QUOTES, 'UTF-8');
                $altSafe   = htmlspecialchars((string) $slide['alt'], ENT_QUOTES, 'UTF-8');
                $imgSafe   = htmlspecialchars((string) $slide['image'], ENT_QUOTES, 'UTF-8');
                $ctaLabel  = htmlspecialchars((string) $slide['cta_label'], ENT_QUOTES, 'UTF-8');
                $ctaUrl    = htmlspecialchars((string) $slide['cta_url'], ENT_QUOTES, 'UTF-8');
                $ctaTarget = !empty($slide['cta_new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                ?>
                <div
                    class="flx-hs-slide<?php echo $isActive ? ' is-active' : ''; ?>"
                    data-flx-hs-slide="<?php echo $idx; ?>"
                    role="group"
                    aria-roledescription="slide"
                    aria-label="<?php echo ($idx + 1) . ' ' . $slideOfTpl . ' ' . $totalSlides; ?>"
                    aria-hidden="<?php echo $isActive ? 'false' : 'true'; ?>"
                >
                    <?php if ($imgSafe !== '') : ?>
                        <img
                            class="flx-hs-img"
                            src="<?php echo $imgSafe; ?>"
                            alt="<?php echo $altSafe; ?>"
                            loading="<?php echo $isActive ? 'eager' : 'lazy'; ?>"
                            fetchpriority="<?php echo $isActive ? 'high' : 'auto'; ?>"
                            decoding="async"
                        />
                    <?php endif; ?>

                    <div class="flx-hs-scrim" aria-hidden="true"></div>

                    <?php if ($titleSafe !== '' || $subSafe !== '' || ($ctaLabel !== '' && $ctaUrl !== '')) : ?>
                        <div class="flx-hs-content">
                            <?php if ($titleSafe !== '') : ?>
                                <h2 class="flx-hs-title"><?php echo $titleSafe; ?></h2>
                            <?php endif; ?>
                            <?php if ($subSafe !== '') : ?>
                                <p class="flx-hs-sub"><?php echo $subSafe; ?></p>
                            <?php endif; ?>
                            <?php if ($ctaLabel !== '' && $ctaUrl !== '') : ?>
                                <a class="flx-hs-cta" href="<?php echo $ctaUrl; ?>"<?php echo $ctaTarget; ?> tabindex="<?php echo $isActive ? '0' : '-1'; ?>"><?php echo $ctaLabel; ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalSlides > 1 && $showArrows) : ?>
            <button type="button" class="flx-hs-arrow flx-hs-prev" data-flx-hs-prev="1" aria-label="<?php echo $prevAria; ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                    <path d="M12.5 4.5L7 10L12.5 15.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button type="button" class="flx-hs-arrow flx-hs-next" data-flx-hs-next="1" aria-label="<?php echo $nextAria; ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                    <path d="M7.5 4.5L13 10L7.5 15.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        <?php endif; ?>
    </div>

    <?php if ($totalSlides > 1 && ($showDots || $autoplay)) : ?>
        <div class="flx-hs-controls">
            <?php if ($showDots) : ?>
                <div class="flx-hs-dots" role="tablist" aria-label="<?php echo $ariaLabel; ?>">
                    <?php foreach ($slides as $idx => $slide) : ?>
                        <button
                            type="button"
                            class="flx-hs-dot<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                            data-flx-hs-dot="<?php echo $idx; ?>"
                            role="tab"
                            aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
                            aria-label="<?php echo ($idx + 1) . ' ' . $slideOfTpl . ' ' . $totalSlides; ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($autoplay) : ?>
                <button
                    type="button"
                    class="flx-hs-toggle"
                    data-flx-hs-toggle="1"
                    aria-pressed="false"
                    aria-label="<?php echo $pauseLabel; ?>"
                ><?php echo $pauseLabel; ?></button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
