<?php
/**
 * Contact Subjects - ViewModel/Form.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\ViewModel;

class Form implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    public const SUBJECTS = [
        'order' => 'Existing order',
        'delivery' => 'Delivery and tracking',
        'return' => 'Return or withdrawal',
        'warranty' => 'Warranty or damaged product',
        'products' => 'Products and installation',
        'payment' => 'Invoice and payment',
        'account' => 'Account, points or vouchers',
        'other' => 'Other request',
    ];

    public function __construct(private \Magento\Customer\Model\Session $session) {}

    public function telephone(): string
    {
        if (!$this->session->isLoggedIn()) {
            return '';
        }
        $customer = $this->session->getCustomerData();
        $addresses = $customer->getAddresses() ?? [];
        foreach ([$customer->getDefaultShipping(), $customer->getDefaultBilling()] as $id) {
            foreach ($addresses as $address) {
                if ($id && (string)$address->getId() === (string)$id && trim((string)$address->getTelephone()) !== '') {
                    return (string)$address->getTelephone();
                }
            }
        }
        foreach ($addresses as $address) {
            if (trim((string)$address->getTelephone()) !== '') {
                return (string)$address->getTelephone();
            }
        }
        return '';
    }
}
