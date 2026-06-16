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

/* @bundles/CoreBundle/Assets/pictograms/on-premises--02.svg */
class __TwigTemplate_ba1e9262dea6fa7e3b485d5b1ea272a9 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,31.36h-6v-0.72h5.64V1.36H15.36V9h-0.72V1\tc0-0.199,0.161-0.36,0.36-0.36h16c0.199,0,0.36,0.161,0.36,0.36v30C31.36,31.199,31.199,31.36,31,31.36z M23,31.36H1\tc-0.199,0-0.36-0.161-0.36-0.36V11c0-0.199,0.161-0.36,0.36-0.36h22c0.199,0,0.36,0.161,0.36,0.36v20\tC23.36,31.199,23.199,31.36,23,31.36z M1.36,30.64h21.28v-4.28H1.36V30.64z M1.36,25.64h21.28v-4.28H1.36V25.64z M1.36,20.64h21.28\tv-4.28H1.36V20.64z M1.36,15.64h21.28v-4.28H1.36V15.64z M21,28.36h-6v-0.72h6V28.36z M5,28.36H3v-0.72h2V28.36z M27.36,25h-0.72v-2\th0.721L27.36,25L27.36,25z M21,23.36h-6v-0.72h6V23.36z M5,23.36H3v-0.72h2V23.36z M27.36,19h-0.72v-2h0.721L27.36,19L27.36,19z M21,18.36h-6v-0.72h6V18.36z M5,18.36H3v-0.72h2V18.36z M21,13.36h-6v-0.72h6V13.36z M5,13.36H3v-0.72h2V13.36z M27.36,13h-0.72v-2\th0.721L27.36,13L27.36,13z M27.36,7h-0.72V5h0.721L27.36,7L27.36,7z M23.36,7h-0.72V5h0.721L23.36,7L23.36,7z M19.36,7h-0.72V5\th0.721L19.36,7L19.36,7z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/on-premises--02.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/on-premises--02.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/on-premises--02.svg");
    }
}
