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

/* @MauticLead/Import/_upload_form.html.twig */
class __TwigTemplate_567035e176d4f2decf938c50125c8600 extends Template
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
        // line 5
        $context["uploadMaxFilesize"] = Twig\Extension\CoreExtension::replace($this->env->getFunction('ini_get')->getCallable()("upload_max_filesize"), ["M" => ""]);
        // line 6
        yield "<div class=\"row animation--slide-in-up\">
    <div class=\"col-lg-offset-3 col-sm-offset-1 col-md-offset-2 col-md-8 col-lg-6\">
        <div class=\"pt-40\">
            ";
        // line 9
        yield from $this->load("@MauticCore/Components/pictogram.html.twig", 9)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "upload--02", "size" => 64]));
        // line 13
        yield "            <h2 class=\"mt-lg mb-xs\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.start.instructions.choose_file"), "html", null, true);
        yield "</h2>
            <div class=\"text-secondary mb-lg\">";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.start.instructions.upload_size", ["%size%" => (isset($context["uploadMaxFilesize"]) || array_key_exists("uploadMaxFilesize", $context) ? $context["uploadMaxFilesize"] : (function () { throw new RuntimeError('Variable "uploadMaxFilesize" does not exist.', 14, $this->source); })())]), "html", null, true);
        yield "</div>
            <div class=\"row\">
                <div class=\"panel\">
                    <div class=\"panel-body\">
                        ";
        // line 18
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), 'form_start');
        yield "
                        <div class=\"small text-secondary\"> ";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.start.instructions.format"), "html", null, true);
        yield ": CSV</div>
                        <div class=\"input-group well mt-xs\">
                            ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "file", [], "any", false, false, false, 21), 'widget', ["label" => "mautic.lead.import.csv.parser.config"]);
        yield "
                            <span class=\"input-group-btn\">
                                ";
        // line 23
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 23, $this->source); })()), "start", [], "any", false, false, false, 23), 'widget');
        yield "
                            </span>
                        </div>
                        <div class=\"row\">
                            ";
        // line 27
        $context["sampleContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 28
            yield "                                <div class=\"d-flex fd-row-md fd-column fw-wrap fw-nowrap-md gap-md\">
                                    ";
            // line 29
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "batchlimit", [], "any", false, false, false, 29), 'row');
            yield "
                                    ";
            // line 30
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "delimiter", [], "any", false, false, false, 30), 'row');
            yield "
                                    ";
            // line 31
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "enclosure", [], "any", false, false, false, 31), 'row');
            yield "
                                    ";
            // line 32
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "escape", [], "any", false, false, false, 32), 'row');
            yield "
                                </div>
                                <div class=\"tile mt-lg\">
                                    <div class=\"row-no-gutters gap-sm fw-nowrap-md\">
                                        <div class=\"col-md-8 gap-xs\">
                                            <h5 class=\"fw-b\"> ";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.start.instructions.sample"), "html", null, true);
            yield "</h5>
                                            <span> ";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.start.instructions.sample.description"), "html", null, true);
            yield "</span>
                                        </div>
                                        <div class=\"col-md-4 ai-end jc-center\">
                                            ";
            // line 41
            yield from $this->load("@MauticCore/Helper/button.html.twig", 41)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.download", "icon" => "ri-download-line", "variant" => "tertiary", "size" => "sm", "href" => "/app/bundles/LeadBundle/Assets/contacts_sample.csv", "attributes" => ["download" => ""]]]]));
            // line 55
            yield "                                        </div>
                                    </div>
                                </div>
                            ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 59
        yield "                            ";
        yield from $this->load("@MauticCore/Helper/accordion.html.twig", 59)->unwrap()->yield(CoreExtension::merge($context, ["items" => [["title" => "mautic.lead.import.csv_settings", "content" =>         // line 63
(isset($context["sampleContent"]) || array_key_exists("sampleContent", $context) ? $context["sampleContent"] : (function () { throw new RuntimeError('Variable "sampleContent" does not exist.', 63, $this->source); })())]]]));
        // line 67
        yield "                        </div>
                        ";
        // line 68
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 68, $this->source); })()), 'form_end');
        yield "
                    </div>
                </div>
            </div>
            ";
        // line 72
        if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("lead:lists:create")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 73
            yield "                ";
            yield from $this->load("@MauticCore/Components/card.html.twig", 73)->unwrap()->yield(CoreExtension::merge($context, ["type" => "feature", "image" => ["src" => "app/bundles/LeadBundle/Assets/images/google-deepmind-KdjO4qoBb3E-unsplash.jpg", "alt" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.segment.card.image.alt")], "ctaType" => "new tab", "heading" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.segment.card.heading"), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_segment_action", ["objectAction" => "new"]), "attributes" => ["target" => "_blank"]]));
            // line 86
            yield "            ";
        }
        // line 87
        yield "        </div>
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Import/_upload_form.html.twig";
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
        return array (  150 => 87,  147 => 86,  144 => 73,  142 => 72,  135 => 68,  132 => 67,  130 => 63,  128 => 59,  121 => 55,  119 => 41,  113 => 38,  109 => 37,  101 => 32,  97 => 31,  93 => 30,  89 => 29,  86 => 28,  84 => 27,  77 => 23,  72 => 21,  67 => 19,  63 => 18,  56 => 14,  51 => 13,  49 => 9,  44 => 6,  42 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Import/_upload_form.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Import/_upload_form.html.twig");
    }
}
