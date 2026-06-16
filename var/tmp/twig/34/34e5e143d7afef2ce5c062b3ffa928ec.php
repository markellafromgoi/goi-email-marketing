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

/* @bundles/CoreBundle/Assets/pictograms/snowflake.svg */
class __TwigTemplate_2296a5fa8321fc8e0ff2ac99d6d113b2 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M24.36,30h-0.72v-5.851l-7.28-7.28V28h-0.72V16.869\tl-7.28,7.28V30H7.64v-5.131l-4.386,4.386l-0.509-0.51L7.13,24.36H2v-0.72h5.851l7.28-7.28H9.126l-4.901,3.921l-0.45-0.562\tl4.199-3.359H3v-0.72h4.974l-4.199-3.359l0.45-0.562l4.901,3.921h6.004L7.85,8.36H2V7.64h5.131L2.746,3.254l0.509-0.509L7.64,7.131\tV2h0.72v5.851l7.28,7.28V4h0.72v11.131l7.28-7.28V2h0.721v5.131l4.385-4.385l0.51,0.509L24.869,7.64H30v0.72h-5.851l-7.28,7.28\th6.005l4.901-3.921l0.449,0.562l-4.198,3.359H29v0.72h-4.974l4.198,3.359l-0.449,0.562l-4.901-3.921h-6.005l7.28,7.28H30v0.721\th-5.131l4.386,4.385l-0.51,0.51L24.36,24.87C24.36,24.87,24.36,30,24.36,30z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/snowflake.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/snowflake.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/snowflake.svg");
    }
}
