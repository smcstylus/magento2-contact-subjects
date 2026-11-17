<?php
/**
 * Contact Subjects - Block/Adminhtml/About/Index.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_ContactSubjects';
    }

    public function getIconClass(): string
    {
        return 'ri-mail-send-line';
    }

    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_contact_subjects']);
    }

    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smccontactsubjects/help/index');
    }

    public function getCapabilityGroups(): array
    {
        return [[
            'label' => (string)__('Native contact form'),
            'items' => [
                ['icon' => 'ri-list-check-2', 'title' => (string)__('Required subject'), 'text' => (string)__('The customer picks a subject from a list you define per Store View. A missing or unknown subject is refused before Magento sends the email.')],
                ['icon' => 'ri-mail-send-line', 'title' => (string)__('Subject in the email'), 'text' => (string)__('The chosen subject is written at the top of the message, in the language of the store the customer used. Magento\'s own email has no subject line for it.')],
                ['icon' => 'ri-phone-line', 'title' => (string)__('Phone pre-filled'), 'text' => (string)__('Signed-in customers see the telephone of their default address already in the form. Guests never do, and nothing is stored by the module.')],
            ],
        ]];
    }

    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Write your subjects'),
                'text' => (string)__('Open the settings, keep the shipped subjects or write your own, one "key|Label" per line. Use the Store View selector to write the labels in another language.'),
                'url' => $this->getConfigUrl(),
                'link' => (string)__('Open settings'),
            ],
            [
                'title' => (string)__('Check the contact page'),
                'text' => (string)__('The subject field appears in the contact form of the theme. The contact page is excluded from full-page cache because it can show customer data.'),
            ],
        ];
    }
}
