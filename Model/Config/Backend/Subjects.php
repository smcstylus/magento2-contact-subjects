<?php
/**
 * Contact Subjects - Model/Config/Backend/Subjects.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;
use SMCstylus\ContactSubjects\Model\Config;

/**
 * Refuses a subject list that would silently lose lines: every non-empty line must be a unique "key|Label".
 */
class Subjects extends \Magento\Framework\App\Config\Value
{
    private const MAX = 30;

    public function beforeSave()
    {
        $lines = array_filter(array_map('trim', preg_split('/\R/', (string)$this->getValue()) ?: []), 'strlen');
        if (($lines && count(Config::parse(implode("\n", $lines))) !== count($lines)) || count($lines) > self::MAX) {
            throw new LocalizedException(__('Subjects: write one "key|Label" per line (at most %1), the key using only a-z, 0-9, "_" or "-" (up to 32 characters) and being unique.', self::MAX));
        }
        $this->setValue(implode("\n", $lines));
        return parent::beforeSave();
    }
}
