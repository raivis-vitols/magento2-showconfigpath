<?php

declare(strict_types=1);

namespace ArchApps\ShowConfigPath\Plugin;

use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Config\Block\System\Config\Form\Field as Subject;

class ConfigFormField
{
    public function aroundRender(Subject $subject, callable $proceed, AbstractElement $element): string
    {
        $fieldConfig = $element->getData('field_config');

        if ($fieldConfig === null) {
            return $proceed($element);
        }

        $configPath = $fieldConfig['config_path'] ?? "{$fieldConfig['path']}/{$fieldConfig['id']}";
        $configPathHtml = "<span class='aa-scp-path-comment'>$configPath</span>";

        $element->setData('comment', $configPathHtml . $element->getData('comment'));
        $html = $proceed($element);
        $hasInput = str_contains(html_entity_decode($html), "name=\"{$element->getName()}");

        return $hasInput ? $html : str_replace($configPathHtml, '', $html);
    }
}
