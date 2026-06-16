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

/* @bundles/CoreBundle/Controller/FormThemeTrait.php */
class __TwigTemplate_827c2ef9e4217035e9f73a890dca6d28 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormInterface;
use Twig\\Environment;

trait FormThemeTrait
{
    /**
     * Sets a specific theme for the form.
     *
     * @param FormInterface<mixed> \$form
     * @param mixed                \$themes
     *
     * @return \\Symfony\\Component\\Form\\FormView
     */
    protected function setFormTheme(FormInterface \$form, Environment \$twig, \$themes = null)
    {
        \$formView = \$form->createView();

        // Extract form theme from options if applicable
        \$fieldThemes = [];
        \$findThemes  = function (\$form, \$formView) use (\$twig, &\$findThemes, &\$fieldThemes): void {
            /** @var Form \$field */
            foreach (\$form as \$name => \$field) {
                \$fieldView = \$formView[\$name];
                if (\$theme = \$field->getConfig()->getOption(\x27default_theme\x27)) {
                    \$fieldThemes[] = \$theme;
                    \$twig->get(\x27form\x27)->setTheme(\$fieldView, \$theme);
                }

                if (\$field->count()) {
                    \$findThemes(\$field, \$fieldView);
                }
            }
        };

        \$findThemes(\$form, \$formView);

        \$themes = (array) \$themes;
        \$themes = array_values(array_unique(array_merge(\$themes, \$fieldThemes)));

        \$twig->get(\x27form\x27)->setTheme(\$formView, \$themes);

        return \$formView;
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
        return "@bundles/CoreBundle/Controller/FormThemeTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/FormThemeTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/FormThemeTrait.php");
    }
}
