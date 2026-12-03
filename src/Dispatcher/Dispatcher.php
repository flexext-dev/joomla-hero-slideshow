<?php
/**
 * @package     FlexExt.HeroSlider
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\HeroSlider\Site\Dispatcher;

\defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $params = $data['params'];

        $helper = $this->getHelperFactory()->getHelper('HeroSliderHelper');

        $data['slides']       = $helper->getSlides($params);
        $data['sliderHeight'] = in_array((int) $params->get('slider_height', 480), [360, 480, 580], true)
            ? (int) $params->get('slider_height', 480)
            : 480;
        $data['transition']   = (string) $params->get('transition', 'fade') === 'slide' ? 'slide' : 'fade';
        $data['autoplay']     = (int) $params->get('autoplay', 1) === 1;
        $data['interval']     = max(2500, min(15000, (int) $params->get('interval', 5500)));
        $data['showArrows']   = (int) $params->get('show_arrows', 1) === 1;
        $data['showDots']     = (int) $params->get('show_dots', 1) === 1;
        $data['themeMode']    = in_array((string) $params->get('theme_mode', 'auto'), ['auto', 'light', 'dark'], true)
            ? (string) $params->get('theme_mode', 'auto')
            : 'auto';
        $data['moduleId']     = (int) ($data['module']->id ?? 0);

        return $data;
    }
}
