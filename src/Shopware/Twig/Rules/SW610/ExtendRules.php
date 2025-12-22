<?php

namespace Rejuvenate\Shopware\Twig\Rules\SW610;

use Rejuvenate\Base\Action\Decorator\OnceAction;
use Rejuvenate\Core\Parser\Pattern\Pattern;
use Rejuvenate\Core\Rule\AbstractRule;
use Rejuvenate\Shopware\Twig\Action\Comment\DeprecatedTemplateCommentAction;
use Rejuvenate\Shopware\Twig\Matcher\Decorator\SwExtendsDecorateMatcher;
use Rejuvenate\Shopware\Twig\TwigAttributeRule;

#[TwigAttributeRule("twig-shopware-extends", "6.1.0")]
class ExtendRules extends AbstractRule
{
    public function patterns(): array
    {
        return [
            new Pattern(
                new SwExtendsDecorateMatcher("~@Storefront/storefront/page/newsletter/index.html.twig~"),
                new OnceAction(new DeprecatedTemplateCommentAction("@Storefront/storefront/element/cms-element-form/newsletter-form.html.twig"))
            ),
            new Pattern(
                new SwExtendsDecorateMatcher("~@Storefront/storefront/page/contact/index.html.twig~"),
                new OnceAction(new DeprecatedTemplateCommentAction("@Storefront/storefront/element/cms-element-form/contact-form.html.twig"))
            )
        ];
    }
}