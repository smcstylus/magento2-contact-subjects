<?php
/**
 * Contact Subjects - Plugin/ContactMail.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Plugin;

use Magento\Contact\Model\Mail;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use SMCstylus\ContactSubjects\Model\Config;
use SMCstylus\ContactSubjects\Model\MessageData;

class ContactMail
{
    public function __construct(private Config $config) {}

    public function beforeSend(Mail $mail, $replyTo, array $variables): array
    {
        if (!$this->config->isEnabled()) {
            return [$replyTo, $variables];
        }
        $data = $variables['data'] ?? null;
        $key = $data instanceof DataObject ? $data->getData('subject') : null;
        $subjects = $this->config->subjects();
        if (!is_string($key) || !isset($subjects[$key])) {
            throw new LocalizedException(__('Please select a subject.'));
        }
        // Change only mail variables; native error persistence keeps the original message.
        $variables['data'] = new MessageData($data->getData(), $subjects[$key], $this->config->addToMessage());
        return [$replyTo, $variables];
    }
}
