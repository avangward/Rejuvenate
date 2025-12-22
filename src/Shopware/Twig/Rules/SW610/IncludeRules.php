<?php

namespace Rejuvenate\Shopware\Twig\Rules\SW610;

use Rejuvenate\Base\Action\Decorator\OnceAction;
use Rejuvenate\Core\Parser\Pattern\Pattern;
use Rejuvenate\Core\Rule\AbstractRule;
use Rejuvenate\Shopware\Twig\Action\Comment\DeprecatedTemplateIncludeCommentAction;
use Rejuvenate\Shopware\Twig\Matcher\Decorator\SwIncludeDecorateMatcher;
use Rejuvenate\Shopware\Twig\TwigAttributeRule;

#[TwigAttributeRule("twig-include", "6.1.0")]
class IncludeRules extends AbstractRule
{
    public function patterns(): array
    {
        return [
            new Pattern(
                new SwIncludeDecorateMatcher("~@Storefront/storefront/page/newsletter/index.html.twig~"),
                new OnceAction(new DeprecatedTemplateIncludeCommentAction("@Storefront/storefront/element/cms-element-form/newsletter-form.html.twig"))
            ),
            new Pattern(
                new SwIncludeDecorateMatcher("~@Storefront/storefront/page/contact/index.html.twig~"),
                new OnceAction(new DeprecatedTemplateIncludeCommentAction("@Storefront/storefront/element/cms-element-form/contact-form.html.twig"))
            )
        ];
    }
}