<?php
/**
 * Contact Subjects - Block/Adminhtml/Help/Index.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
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

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smccontactsubjects/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'behaviour',
                'title' => (string)__('What it changes'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The native contact form gets a required Subject list. When the form is sent, the subject is checked first: a missing or unknown one shows `Please select a subject.` and nothing is emailed. Magento\'s own validation, error messages, form data and email service are used unchanged.')],
                    ['type' => 'note', 'text' => (string)__('The module stores nothing and adds no tables. Turning it off, or setting Require a subject to No, gives back the native contact form and email.')],
                ],
            ],
            [
                'id' => 'subjects',
                'title' => (string)__('Subjects'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Write one subject per line as `key|Label`. The key is the technical name sent by the form: use a-z, 0-9, `_` or `-`, up to 32 characters, unique in the list. The label is what customers and the email show.')],
                    ['type' => 'table', 'head' => [(string)__('Line'), (string)__('Customer sees')], 'rows' => [
                        ['delivery|Delivery and tracking', (string)__('Delivery and tracking')],
                        ['quote|Quote request', (string)__('Quote request')],
                    ]],
                    ['type' => 'note', 'text' => (string)__('The shipped labels are translated by the module. A label you write yourself is shown exactly as typed, so on each Store View uncheck Use Default and write it in that store\'s language. Keep each key the same in every language.')],
                    ['type' => 'warn', 'text' => (string)__('The settings page refuses a list with a malformed or repeated key, an empty label, or more than 30 subjects. Changing a key only affects forms already open in a browser, which are refused until reloaded.')],
                ],
            ],
            [
                'id' => 'email',
                'title' => (string)__('The email'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('With Add the subject to the email on, the message starts with `Subject: <label>`, followed by the customer\'s text. The word and the label are translated into the language of the store view the customer wrote from, not the language of the admin who reads it.')],
                    ['type' => 'note', 'text' => (string)__('For the line breaks of the customer\'s message to show in the email, the contact email template must print the message with `escape|nl2br`. Magento\'s default template does not.')],
                ],
            ],
            [
                'id' => 'telephone',
                'title' => (string)__('Phone number'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('For a signed-in customer the Phone Number field starts with the telephone of the default shipping address, then the default billing address, then any other saved address. A value the customer already typed or posted is never replaced. Guests always get an empty field.')],
                ],
            ],
            [
                'id' => 'stores',
                'title' => (string)__('Store View rules'),
                'blocks' => [
                    ['type' => 'ol', 'items' => [
                        (string)__('At Default Config, set the shared values.'),
                        (string)__('Choose a Store View in Magento\'s scope selector.'),
                        (string)__('Uncheck Use Default beside a field and save the value that Store View needs.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('The theme must render the subject field from the module\'s view model; with the module off or the list empty, the field is not shown at all.')],
                ],
            ],
            [
                'id' => 'urls',
                'title' => (string)__('Address of the contact page in the account'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The contact form of the customer account (Help and contact) is a page of its own. Its address is a setting for each store view (Storefront URLs > Help and Contact Page): write the word in that store\'s language, and the links in the shop and in emails use it as /<key>.')],
                    ['type' => 'note', 'text' => (string)__('A key that is empty, or not made of lowercase letters, digits and hyphens, falls back to `help-contact`. The native address `/customer/account/?section=contact` keeps working. The public contact page keeps its native address.')],
                ],
            ],
        ];
    }
}
