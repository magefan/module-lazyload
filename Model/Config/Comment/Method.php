<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 *
 * Glory to Ukraine! Glory to the heroes!
 */

declare(strict_types=1);

namespace Magefan\LazyLoad\Model\Config\Comment;

use Magento\Config\Model\Config\CommentInterface;
use Magento\Framework\Module\Manager as ModuleManager;

class Method implements CommentInterface
{
    /**
     * @var ModuleManager
     */
    private $moduleManager;

    /**
     * @param ModuleManager $moduleManager
     */
    public function __construct(
        ModuleManager $moduleManager
    ) {
        $this->moduleManager = $moduleManager;
    }

    /**
     * Get method field comment
     *
     * @param string $elementValue
     * @return string
     */
    public function getCommentText($elementValue)
    {
        $comment = (string)__(
            'Images that already have the loading attribute or fetchpriority="high" are not changed.'
        );

        if ($this->moduleManager->isEnabled('Swissup_Breeze')) {
            $comment .= '<br/><strong>' . __(
                'Swissup Breeze is detected. Breeze themes already add native loading="lazy" to images,'
                . ' so these images are skipped and the Native Browser Lazy Loading method is recommended.'
            ) . '</strong>';
        }

        return $comment;
    }
}
