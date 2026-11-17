<?php
/**
 * Contact Subjects - Model/Config.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Store View settings of the module (Stores > Configuration > SMCstylus > Contact Subjects).
 */
class Config
{
    public const KEY_PATTERN = '/^[a-z0-9_-]{1,32}$/';
    private const PATH = 'smc_contact_subjects/general/';

    public function __construct(private ScopeConfigInterface $scopeConfig) {}

    /** Enabled and at least one usable subject; otherwise the native form is left untouched. */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::PATH . 'enabled', ScopeInterface::SCOPE_STORE) && $this->subjects() !== [];
    }

    /** @return array<string,string> key => label as written in the settings (translated when displayed) */
    public function subjects(): array
    {
        return self::parse((string)$this->scopeConfig->getValue(self::PATH . 'subjects', ScopeInterface::SCOPE_STORE));
    }

    public function addToMessage(): bool
    {
        return $this->scopeConfig->isSetFlag(self::PATH . 'add_to_message', ScopeInterface::SCOPE_STORE);
    }

    public function prefillTelephone(): bool
    {
        return $this->scopeConfig->isSetFlag(self::PATH . 'prefill_telephone', ScopeInterface::SCOPE_STORE);
    }

    /**
     * One "key|Label" per line; malformed lines are skipped (the settings page refuses to save them).
     *
     * @return array<string,string>
     */
    public static function parse(string $raw): array
    {
        $subjects = [];
        foreach (preg_split('/\R/', $raw) ?: [] as $line) {
            $parts = explode('|', $line, 2);
            $key = trim($parts[0]);
            $label = trim($parts[1] ?? '');
            if ($label !== '' && preg_match(self::KEY_PATTERN, $key) && !isset($subjects[$key])) {
                $subjects[$key] = $label;
            }
        }
        return $subjects;
    }
}
