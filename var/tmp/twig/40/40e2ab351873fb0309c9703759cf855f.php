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

/* @bundles/LeadBundle/Assets/contacts_sample.csv */
class __TwigTemplate_4a2ebcfaec21661fb4c89c052aca54cd extends Template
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
        yield "points,title,firstname,lastname,company,position,email,phone,mobile,address1,address2,city,state,zipcode,timezone,country,fax,preferred_locale,attribution_date,attribution,website,facebook,foursquare,instagram,linkedin,skype,twitter,stage
2520,,Dell,Joost,ABC Company,Marketing Lead,djoost5j@example.com,,57912345678,ABC Street,ABC District,ABC City,Sao Paulo,79270-000,America/Sao_Paulo,Brazil,,pt_BR,,,http://example.com,,,,,,,";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Assets/contacts_sample.csv";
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
        return new Source("", "@bundles/LeadBundle/Assets/contacts_sample.csv", "/var/www/html/mautic/app/bundles/LeadBundle/Assets/contacts_sample.csv");
    }
}
