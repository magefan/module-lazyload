<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 *
 * Glory to Ukraine! Glory to the heroes!
 */

declare(strict_types=1);

namespace Magefan\LazyLoad\Plugin\Swissup\Breeze\Model\Filter\Dom;

use Magefan\LazyLoad\Model\Config;

class PreloadCriticalImagesPlugin
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @param Config $config
     */
    public function __construct(
        Config $config
    ) {
        $this->config = $config;
    }

    /**
     * Do not lazy load images that Breeze marks as critical
     *
     * @param mixed $subject
     * @param callable $proceed
     * @param \DOMDocument $document
     * @return mixed
     */
    public function aroundProcess($subject, callable $proceed, \DOMDocument $document)
    {
        if (!$this->config->getEnabled() || !$this->config->getIsJavascriptLazyLoadMethod()) {
            return $proceed($document);
        }

        $lazyImages = [];
        foreach ($document->getElementsByTagName('img') as $node) {
            if (!$node->getAttribute('data-original')) {
                continue;
            }

            $lazyImages[] = [
                $node,
                $node->getAttribute('src'),
                $node->hasAttribute('srcset') ? $node->getAttribute('srcset') : null
            ];
            $node->setAttribute('src', $node->getAttribute('data-original'));
            if ($node->getAttribute('data-originalset')) {
                $node->setAttribute('srcset', $node->getAttribute('data-originalset'));
            }
        }

        $result = $proceed($document);

        foreach ($lazyImages as [$node, $src, $srcset]) {
            if ($node->getAttribute('fetchpriority') === 'high') {
                $node->removeAttribute('data-original');
                $node->removeAttribute('data-originalset');
                $this->loadPictureSources($node);
                continue;
            }

            $node->setAttribute('src', $src);
            if ($srcset !== null) {
                $node->setAttribute('srcset', $srcset);
            } else {
                $node->removeAttribute('srcset');
            }
        }

        return $result;
    }

    /**
     * Replace lazy load placeholders in picture sources
     *
     * @param \DOMElement $node
     * @return void
     */
    private function loadPictureSources(\DOMElement $node): void
    {
        $picture = $node->parentNode;
        if (!$picture instanceof \DOMElement || strtolower($picture->nodeName) !== 'picture') {
            return;
        }

        foreach ($picture->getElementsByTagName('source') as $source) {
            if ($source->getAttribute('data-originalset')) {
                $source->setAttribute('srcset', $source->getAttribute('data-originalset'));
                $source->removeAttribute('data-originalset');
                $source->removeAttribute('data-srcset');
                $source->removeAttribute('data-src');
            }
        }
    }
}
