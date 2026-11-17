<?php
/**
 * Contact Subjects - Model/MessageData.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Model;

class MessageData extends \Magento\Framework\DataObject
{
    public function __construct(array $data, private string $subjectSource, private bool $prefixMessage = true)
    {
        parent::__construct($data);
    }

    public function getData($key = '', $index = null)
    {
        if ($key === 'subject') {
            return (string)__($this->subjectSource);
        }
        if ($key === 'comment' && $this->prefixMessage) {
            // Native email rendering establishes the store locale after the Mail::send plugin.
            return __('Subject') . ': ' . __($this->subjectSource) . "\n\n" . parent::getData($key, $index);
        }
        return parent::getData($key, $index);
    }
}
