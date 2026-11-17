<?php
/**
 * Contact Subjects - Controller/Adminhtml/About/Index.php.
 *
 * @author    Mihai Calin SIMION <simion.mihai.calin@gmail.com> | https://www.smcstylus.com/
 * @copyright Copyright (c) 2026 Mihai Calin SIMION
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-contact-subjects
 */
declare(strict_types=1);
namespace SMCstylus\ContactSubjects\Controller\Adminhtml\About;
class Index extends \Magento\Backend\App\Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_ContactSubjects::about';
    public function __construct(\Magento\Backend\App\Action\Context $context, private \Magento\Framework\View\Result\PageFactory $pages)
    {
        parent::__construct($context);
    }
    public function execute()
    {
        $page = $this->pages->create();
        $page->setActiveMenu(self::ADMIN_RESOURCE);
        $page->getConfig()->getTitle()->prepend(__('Contact Subjects'));
        return $page;
    }
}
