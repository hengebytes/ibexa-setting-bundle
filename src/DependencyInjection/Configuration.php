<?php

namespace Hengebytes\IbexaSettingBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('hengebytes_ibexa_setting');
        $treeBuilder->getRootNode();

        return $treeBuilder;
    }
}
