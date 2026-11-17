<?php
/**
 * Contact Subjects - Plugin/FormData.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Plugin;

class FormData
{
    public function __construct(private \SMCstylus\ContactSubjects\ViewModel\Form $form, private \SMCstylus\ContactSubjects\Model\Config $config) {}

    public function beforeToHtml(\Magento\Contact\Block\ContactForm $block): void
    {
        // Also covers theme-declared or dynamically created native contact form blocks.
        // Without the view model the theme renders no subject field, matching the disabled plugin on submit.
        $block->setData('contact_subjects', $this->config->isEnabled() ? $this->form : null);
    }
}
