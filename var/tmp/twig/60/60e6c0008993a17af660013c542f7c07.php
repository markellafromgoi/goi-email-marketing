<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/CoreBundle/Twig/Extension/ButtonExtension.php */
class __TwigTemplate_314acd63c33c2ecfed5333899e491fc2 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

declare(strict_types=1);

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class ButtonExtension extends AbstractExtension
{
    public function __construct(
        protected ButtonHelper \$buttonHelper,
        protected RequestStack \$requestStack,
        protected UrlGeneratorInterface \$router,
        protected TranslatorInterface \$translator,
    ) {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27buttonReset\x27, [\$this, \x27reset\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonAdd\x27, [\$this, \x27addButton\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonSetMenuLink\x27, [\$this, \x27setMenuLink\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonSetWrappingTags\x27, [\$this, \x27setWrappingTags\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonSetGroupType\x27, [\$this, \x27setGroupType\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonGetCount\x27, [\$this, \x27getButtonCount\x27]),
            new TwigFunction(\x27buttonsRender\x27, [\$this, \x27render\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonsAdd\x27, [\$this, \x27addButtons\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buttonsAddFromTemplate\x27, [\$this, \x27addButtonsFromTemplate\x27], [\x27is_safe\x27 => [\x27all\x27]]),
        ];
    }

    public function reset(string \$location, string \$groupType = ButtonHelper::TYPE_GROUP, \$item = null): void
    {
        \$this->buttonHelper->reset(
            \$this->requestStack->getCurrentRequest(),
            \$location,
            \$groupType,
            \$item
        );
    }

    /**
     * @param array<string,mixed> \$button
     */
    public function addButton(array \$button): void
    {
        \$this->buttonHelper->addButton(\$button);
    }

    public function setMenuLink(?string \$menuLink): void
    {
        \$this->buttonHelper->setMenuLink(\$menuLink);
    }

    public function setWrappingTags(?string \$wrapOpeningTag, ?string \$wrapClosingTag): void
    {
        \$this->buttonHelper->setWrappingTags(\$wrapOpeningTag, \$wrapClosingTag);
    }

    public function setGroupType(string \$groupType): void
    {
        \$this->buttonHelper->setGroupType(\$groupType);
    }

    public function getButtonCount(): int
    {
        return \$this->buttonHelper->getButtonCount();
    }

    /**
     * @param array<array<string,mixed>> \$buttons
     */
    public function addButtons(array \$buttons): void
    {
        \$this->buttonHelper->addButtons(\$buttons);
    }

    public function render(string \$dropdownHtml = \x27\x27, string \$closingDropdownHtml = \x27\x27): string
    {
        return \$this->buttonHelper->renderButtons(\$dropdownHtml, \$closingDropdownHtml);
    }

    /**
     * @param array<string,bool>   \$templateButtons
     * @param array<string,string> \$query
     * @param array<string,string> \$editAttr
     * @param array<string,string> \$routeVars
     * @param mixed                \$item
     */
    public function addButtonsFromTemplate(
        array \$templateButtons,
        array \$query,
        string \$actionRoute,
        string \$indexRoute,
        string \$langVar,
        string \$nameGetter,
        array \$editAttr = [],
        array \$routeVars = [],
        \$item = null,
        ?string \$tooltip = null,
    ): void {
        foreach (\$templateButtons as \$action => \$enabled) {
            if (!\$enabled) {
                continue;
            }

            \$path     = false;
            \$primary  = false;
            \$priority = 0;

            switch (\$action) {
                case \x27clone\x27:
                case \x27abtest\x27:
                    \$actionQuery = [
                        \x27objectId\x27 => (\x27abtest\x27 == \$action && method_exists(\$item, \x27getVariantParent\x27) && \$item->getVariantParent())
                            ? \$item->getVariantParent()->getId() : \$item->getId(),
                    ];
                    \$icon = (\x27clone\x27 == \$action) ? \x27file-copy-line\x27 : \x27a-b\x27;
                    \$path = \$this->router->generate(\$actionRoute, array_merge([\x27objectAction\x27 => \$action], \$actionQuery, \$query));
                    break;
                case \x27close\x27:
                    \$closeParameters = \$routeVars[\x27close\x27] ?? [];
                    \$icon            = \x27close-line\x27;
                    \$path            = \$this->router->generate(\$indexRoute, \$closeParameters);
                    \$primary         = true;
                    \$priority        = 200;
                    break;
                case \x27new\x27:
                case \x27edit\x27:
                    \$actionQuery = (\x27edit\x27 == \$action) ? [\x27objectId\x27 => \$item->getId()] : [];
                    \$icon        = (\x27edit\x27 == \$action) ? \x27edit-line\x27 : \x27add-line\x27;
                    \$path        = \$this->router->generate(\$actionRoute, array_merge([\x27objectAction\x27 => \$action], \$actionQuery, \$query));
                    \$primary     = true;
                    break;
                case \x27delete\x27:
                    \$this->buttonHelper->addButton(
                        [
                            \x27confirm\x27 => [
                                \x27message\x27 => \$this->translator->trans(
                                    \x27mautic.\x27.\$langVar.\x27.form.confirmdelete\x27,
                                    [\x27%name%\x27 => \$item->\$nameGetter().\x27 (\x27.\$item->getId().\x27)\x27]
                                ),
                                \x27confirmAction\x27 => \$this->router->generate(
                                    \$actionRoute,
                                    array_merge([\x27objectAction\x27 => \x27delete\x27, \x27objectId\x27 => \$item->getId()], \$query)
                                ),
                                \x27template\x27 => \x27delete\x27,
                                \x27btnClass\x27 => false,
                            ],
                            \x27priority\x27 => -1,
                        ]
                    );
                    break;
            }

            if (\$path) {
                \$mergeAttr = (!in_array(\$action, [\x27edit\x27, \x27new\x27])) ? [] : \$editAttr;
                \$btnClass  = in_array(\$action, [\x27new\x27, \x27edit\x27]) ? \x27btn btn-primary\x27 : \x27btn btn-tertiary\x27;

                \$this->buttonHelper->addButton(
                    [
                        \x27attr\x27 => array_merge(
                            [
                                \x27class\x27       => \$btnClass,
                                \x27href\x27        => \$path,
                                \x27data-toggle\x27 => \x27ajax\x27,
                                \x27id\x27          => \$action,
                            ],
                            \$mergeAttr
                        ),
                        \x27iconClass\x27 => \x27ri-\x27.\$icon,
                        \x27btnText\x27   => \$this->translator->trans(\x27mautic.core.form.\x27.\$action),
                        \x27priority\x27  => \$priority,
                        \x27primary\x27   => \$primary,
                        \x27tooltip\x27   => \$tooltip,
                    ]
                );
            }
        }
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Twig/Extension/ButtonExtension.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Twig/Extension/ButtonExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/ButtonExtension.php");
    }
}
