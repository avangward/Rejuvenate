<?php

namespace Rejuvenate\Core\Rule\CompilerPass;

use Rejuvenate\Core\Exception\CompilerPassException;
use Rejuvenate\Core\Rule\Attribute\AbstractAttributeRule;
use Rejuvenate\Core\Rule\RuleInterface;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

abstract class AbstractCompilerPass implements CompilerPassInterface
{
    public function __construct(
        private string $container,
        private string $attribute
    ) {}

    /**
     * @throws \Exception
     */
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition($this->container)) {
            return;
        }

        $containerDefinition = $container->getDefinition($this->container);

        foreach ($container->getDefinitions() as $id => $def) {
            $class = $def->getClass() ?? $id;

            if (!class_exists($class)) continue;

            $reflection = new \ReflectionClass($class);
            $ruleReference = new Reference($id);

            $this->add($reflection, $containerDefinition, $ruleReference, $def);
        }
    }

    /**
     * @throws \Exception
     */
    protected function add(\ReflectionClass $reflection, Definition $definition, Reference $ruleReference, Definition $ruleDefinition): void {
        $attributes = $reflection->getAttributes($this->attribute);
        $classIsImplementedInterface = $reflection->implementsInterface(RuleInterface::class);

        if (empty($attributes)) return;
        if (!$classIsImplementedInterface) {
            throw new CompilerPassException($reflection->name);
        }

        /** @var AbstractAttributeRule $attribute */
        $attribute  = $attributes[0]->newInstance();

        $this->toFillRule($ruleDefinition, $attribute);

        $definition->addMethodCall('add', [$ruleReference]);
    }

    protected function toFillRule(Definition $ruleDefinition, AbstractAttributeRule $attribute): void {
        $ruleDefinition->addMethodCall("setName", [$attribute->name]);
        $ruleDefinition->addMethodCall("setVersion", [$attribute->version]);
    }
}