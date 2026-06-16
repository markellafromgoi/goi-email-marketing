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

/* @bundles/CoreBundle/Assets/pictograms/secure--data.svg */
class __TwigTemplate_81caa74d2a0b6c50aa15ce61111dc121 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16,31.36C8.082,31.36,1.64,24.918,1.64,17V1c0-0.199,0.161-0.36,0.36-0.36h28\tc0.199,0,0.36,0.161,0.36,0.36v16C30.36,24.918,23.918,31.36,16,31.36z M16.36,26.361v4.274c3.757-0.099,7.14-1.723,9.552-4.274\tH16.36z M2.36,1.36V17c0,7.4,5.925,13.444,13.28,13.636V1.36H2.36z M16.36,25.641h10.186c1.033-1.259,1.847-2.705,2.379-4.279H16.36\tV25.641z M16.36,20.641h12.787c0.321-1.159,0.493-2.38,0.493-3.641v-0.64H16.36V20.641z M16.36,15.64h13.28v-4.28H16.36V15.64z M16.36,10.64h13.28V6.36H16.36V10.64z M16.36,5.64h13.28V1.36H16.36V5.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/secure--data.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/secure--data.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/secure--data.svg");
    }
}
