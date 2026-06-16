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

/* @bundles/LeadBundle/Twig/Extension/FormFieldExtension.php */
class __TwigTemplate_5b347c86f8cc16321c5f7ea4064f54b5 extends Template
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

namespace Mautic\\LeadBundle\\Twig\\Extension;

use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

final class FormFieldExtension extends AbstractExtension
{
    public function getFunctions()
    {
        return [
            new TwigFunction(\x27leadFieldCountryChoices\x27, [FormFieldHelper::class, \x27getCountryChoices\x27]),
            new TwigFunction(\x27leadFieldRegionChoices\x27, [FormFieldHelper::class, \x27getRegionChoices\x27]),
            new TwigFunction(\x27leadFieldTimezonesChoices\x27, [FormFieldHelper::class, \x27getTimezonesChoices\x27]),
            new TwigFunction(\x27leadFieldLocaleChoices\x27, [\$this, \x27getLeadFieldLocaleChoices\x27]),
            new TwigFunction(\x27leadFormFieldParseListForChoices\x27, [FormFieldHelper::class, \x27parseListForChoices\x27]),
        ];
    }

    /**
     * Get locale choices with proper key=>value.
     *
     * @return array<string, string>
     */
    public function getLeadFieldLocaleChoices(): array
    {
        return array_flip(FormFieldHelper::getLocaleChoices());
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
        return "@bundles/LeadBundle/Twig/Extension/FormFieldExtension.php";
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
        return new Source("", "@bundles/LeadBundle/Twig/Extension/FormFieldExtension.php", "/var/www/html/mautic/app/bundles/LeadBundle/Twig/Extension/FormFieldExtension.php");
    }
}
