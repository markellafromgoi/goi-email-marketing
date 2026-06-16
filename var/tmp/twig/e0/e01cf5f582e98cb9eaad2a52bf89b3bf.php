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

/* @bundles/CoreBundle/Assets/pictograms/white-paper.svg */
class __TwigTemplate_33f83998601bb8c9848dfafa5d219140 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M11,15.509l-3.254-3.255l0.509-0.509L11,14.491\tl6.745-6.745l0.51,0.509L11,15.509z M28.36,31V7c0-0.096-0.038-0.187-0.105-0.254l-6-6C22.188,0.678,22.096,0.64,22,0.64H4\tC3.801,0.64,3.64,0.801,3.64,1v30c0,0.199,0.161,0.36,0.36,0.36h24C28.199,31.36,28.36,31.199,28.36,31z M4.36,1.36h17.28V7\tc0,0.199,0.161,0.36,0.36,0.36h5.64v23.28H4.36V1.36z M22.36,1.869l4.771,4.771H22.36V1.869z M24,26.64H8v0.721h16V26.64z M24,22.64\tH8v0.721h16V22.64z M24,18.64H8v0.721h16V18.64z M12,4.64H8v0.72h4V4.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/white-paper.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/white-paper.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/white-paper.svg");
    }
}
