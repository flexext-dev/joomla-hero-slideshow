<?php
/**
 * @package     FlexExt.HeroSlider
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\HeroSlider\Site\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

class HerosliderdashboardField extends FormField
{
    protected $type = 'Herosliderdashboard';

    protected function getInput(): string
    {
        $title    = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_TITLE'), ENT_QUOTES, 'UTF-8');
        $subtitle = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_SUBTITLE'), ENT_QUOTES, 'UTF-8');
        $included = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_INCLUDED'), ENT_QUOTES, 'UTF-8');
        $f1       = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_F1'), ENT_QUOTES, 'UTF-8');
        $f2       = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_F2'), ENT_QUOTES, 'UTF-8');
        $f3       = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_F3'), ENT_QUOTES, 'UTF-8');
        $f4       = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_F4'), ENT_QUOTES, 'UTF-8');
        $proTitle = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_PRO_TITLE'), ENT_QUOTES, 'UTF-8');
        $proDesc  = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_PRO_DESC'), ENT_QUOTES, 'UTF-8');
        $proCta   = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_PRO_CTA'), ENT_QUOTES, 'UTF-8');
        $docsCta  = htmlspecialchars(Text::_('MOD_FLEXEXT_HEROSLIDER_DASH_DOCS_CTA'), ENT_QUOTES, 'UTF-8');

        return <<<HTML
<style>
.flx-hsdash-wrap{
    --flx-hd-bg:#ffffff;
    --flx-hd-surface:#f8fafc;
    --flx-hd-border:#cbd5e1;
    --flx-hd-text:#0f172a;
    --flx-hd-muted:#475569;
    --flx-hd-accent:#1d4ed8;
    --flx-hd-btn-bg:#1d4ed8;
    --flx-hd-btn-text:#ffffff;
    --flx-hd-badge-bg:#dbeafe;
    --flx-hd-badge-text:#1e40af;
    background-color:var(--flx-hd-bg);
    color:var(--flx-hd-text);
    border:1px solid var(--flx-hd-border);
    border-radius:12px;
    padding:20px;
    max-width:860px;
    font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
}
[data-bs-theme="dark"] .flx-hsdash-wrap,
[data-color-scheme="dark"] .flx-hsdash-wrap,
.dark .flx-hsdash-wrap{
    --flx-hd-bg:#0f172a;
    --flx-hd-surface:#1e293b;
    --flx-hd-border:#334155;
    --flx-hd-text:#f8fafc;
    --flx-hd-muted:#cbd5e1;
    --flx-hd-accent:#93c5fd;
    --flx-hd-btn-bg:#2563eb;
    --flx-hd-btn-text:#ffffff;
    --flx-hd-badge-bg:#1e3a8a;
    --flx-hd-badge-text:#dbeafe;
}
@media (prefers-color-scheme:dark){
    html:not([data-bs-theme="light"]):not([data-color-scheme="light"]) .flx-hsdash-wrap{
        --flx-hd-bg:#0f172a;
        --flx-hd-surface:#1e293b;
        --flx-hd-border:#334155;
        --flx-hd-text:#f8fafc;
        --flx-hd-muted:#cbd5e1;
        --flx-hd-accent:#93c5fd;
        --flx-hd-btn-bg:#2563eb;
        --flx-hd-btn-text:#ffffff;
        --flx-hd-badge-bg:#1e3a8a;
        --flx-hd-badge-text:#dbeafe;
    }
}
.flx-hsdash-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;}
.flx-hsdash-title{margin:0;font-size:1.25rem;font-weight:700;color:var(--flx-hd-text);background-color:transparent;}
.flx-hsdash-sub{margin:4px 0 0;font-size:.95rem;color:var(--flx-hd-muted);background-color:transparent;}
.flx-hsdash-badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:.78rem;font-weight:700;background-color:var(--flx-hd-badge-bg);color:var(--flx-hd-badge-text);}
.flx-hsdash-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;}
.flx-hsdash-card{background-color:var(--flx-hd-surface);color:var(--flx-hd-text);border:1px solid var(--flx-hd-border);border-radius:10px;padding:16px;}
.flx-hsdash-card h4{margin:0 0 10px;font-size:1rem;font-weight:700;color:var(--flx-hd-text);background-color:transparent;}
.flx-hsdash-list{margin:0;padding-left:18px;color:var(--flx-hd-muted);background-color:transparent;line-height:1.6;}
.flx-hsdash-list li{margin-bottom:4px;}
.flx-hsdash-desc{margin:0 0 14px;font-size:.92rem;color:var(--flx-hd-muted);background-color:transparent;line-height:1.55;}
.flx-hsdash-actions{display:flex;flex-wrap:wrap;gap:10px;}
.flx-hsdash-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;background-color:var(--flx-hd-btn-bg);color:var(--flx-hd-btn-text);border:1px solid var(--flx-hd-btn-bg);}
.flx-hsdash-btn:hover,.flx-hsdash-btn:focus-visible{filter:brightness(1.08);color:var(--flx-hd-btn-text);outline:2px solid var(--flx-hd-accent);outline-offset:2px;}
.flx-hsdash-btn-alt{background-color:var(--flx-hd-bg);color:var(--flx-hd-accent);border:1px solid var(--flx-hd-border);}
.flx-hsdash-btn-alt:hover,.flx-hsdash-btn-alt:focus-visible{color:var(--flx-hd-accent);border-color:var(--flx-hd-accent);}
</style>
<div class="flx-hsdash-wrap">
    <div class="flx-hsdash-head">
        <div>
            <h3 class="flx-hsdash-title">{$title}</h3>
            <p class="flx-hsdash-sub">{$subtitle}</p>
        </div>
        <span class="flx-hsdash-badge">v1.0.0 &middot; Joomla 4 / 5 / 6</span>
    </div>
    <div class="flx-hsdash-grid">
        <div class="flx-hsdash-card">
            <h4>{$included}</h4>
            <ul class="flx-hsdash-list">
                <li>{$f1}</li>
                <li>{$f2}</li>
                <li>{$f3}</li>
                <li>{$f4}</li>
            </ul>
        </div>
        <div class="flx-hsdash-card">
            <h4>{$proTitle}</h4>
            <p class="flx-hsdash-desc">{$proDesc}</p>
            <div class="flx-hsdash-actions">
                <a class="flx-hsdash-btn" href="https://flexext.dev/en-gb/product/joomla-hero-slideshow-pro" target="_blank" rel="noopener noreferrer">{$proCta}</a>
                <a class="flx-hsdash-btn flx-hsdash-btn-alt" href="https://flexext.dev/en-gb/product/joomla-hero-slideshow-free" target="_blank" rel="noopener noreferrer">{$docsCta}</a>
            </div>
        </div>
    </div>
</div>
HTML;
    }
}
