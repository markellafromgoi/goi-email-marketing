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

/* @bundles/CoreBundle/Twig/Extension/FormExtension.php */
class __TwigTemplate_3124767c6df1cc14beba05e36f8230ae extends Template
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

use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Symfony\\Component\\Form\\FormView;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class FormExtension extends AbstractExtension
{
    public function getFunctions()
    {
        return [
            new TwigFunction(\x27formFieldFormatList\x27, [\$this, \x27formatList\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27formContainsErrors\x27, [\$this, \x27containsErrors\x27], [\x27is_safe\x27 => [\x27all\x27]]),
        ];
    }

    /**
     * @param array<string> \$v
     */
    public function formatList(string \$format, array \$v): string
    {
        return FormFieldHelper::formatList(\$format, \$v);
    }

    /**
     * Checks to see if the form and its children has an error.
     *
     * @param array<string> \$excluding
     */
    public function containsErrors(FormView \$form, array \$excluding = []): bool
    {
        if (count(\$form->vars[\x27errors\x27])) {
            return true;
        }
        foreach (\$form->children as \$key => \$child) {
            if (in_array(\$key, \$excluding)) {
                continue;
            }

            if (isset(\$child->vars[\x27errors\x27]) && count(\$child->vars[\x27errors\x27])) {
                return true;
            }

            if (count(\$child->children)) {
                \$hasErrors = \$this->containsErrors(\$child);
                if (\$hasErrors) {
                    return true;
                }
            }
        }

        return false;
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
        return "@bundles/CoreBundle/Twig/Extension/FormExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/FormExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/FormExtension.php");
    }
}
