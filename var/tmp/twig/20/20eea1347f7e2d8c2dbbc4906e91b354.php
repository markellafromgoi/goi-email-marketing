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

/* @MauticWebhook/Modules/webhooks_card.html.twig */
class __TwigTemplate_31c9d0ff80ceda0081be0df5e81adfe0 extends Template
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
        yield "<div class=\"col-lg-12\">
    <h3 class=\"mt-80 mb-md\">";
        // line 2
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.webhook.card.interesting"), "html", null, true);
        yield "</h3>
    ";
        // line 3
        yield from $this->load("@MauticCore/Components/card.html.twig", 3)->unwrap()->yield(CoreExtension::merge($context, ["type" => "feature--large", "aspectRatio" => "2:1", "ctaType" => "local", "image" => ["src" => "app/bundles/WebhookBundle/Assets/images/google-deepmind-erunoELfh50-unsplash.jpg", "alt" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.webhook.card.image.alt")], "eyebrow" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.webhook.webhooks"), "heading" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.webhook.card.heading"), "copy" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.webhook.card.copy"), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_webhook_index"), "attributes" => ["data-toggle" => "ajax"]]));
        // line 16
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticWebhook/Modules/webhooks_card.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  51 => 16,  49 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticWebhook/Modules/webhooks_card.html.twig", "/var/www/html/mautic/app/bundles/WebhookBundle/Resources/views/Modules/webhooks_card.html.twig");
    }
}
