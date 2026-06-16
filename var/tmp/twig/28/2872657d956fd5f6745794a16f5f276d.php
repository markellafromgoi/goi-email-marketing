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

/* @MauticSms/Sms/form.html.twig */
class __TwigTemplate_a0681980d9bc9c7f995be4c4782ecf72 extends Template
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

        $this->blocks = [
            'mauticContent' => [$this, 'block_mauticContent'],
            'primaryFormContent' => [$this, 'block_primaryFormContent'],
            'rightFormContent' => [$this, 'block_rightFormContent'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@MauticCore/FormTheme/form_simple.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 2
        $this->env->getRuntime("Symfony\\Component\\Form\\FormRenderer")->setTheme((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 2, $this->source); })()), ["@MauticSms/FormTheme/SmsSendList/smssend_list_row.html.twig"], true);
        // line 8
        $context["type"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 8, $this->source); })()), "getSmsType", [], "method", false, false, false, 8);
        // line 9
        $context["isExisting"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 9, $this->source); })()), "getId", [], "method", false, false, false, 9);
        // line 10
        $context["translationBase"] = "mautic.sms";
        // line 11
        $context["mauticContent"] = "sms";
        // line 1
        $this->parent = $this->load("@MauticCore/FormTheme/form_simple.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "sms";
        yield from [];
    }

    // line 13
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_primaryFormContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 14
        yield "<div class=\"row\">
    <div class=\"col-md-6\">
        ";
        // line 16
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 16, $this->source); })()), "name", [], "any", false, false, false, 16), 'row');
        yield "
    </div>
</div>

<div class=\"row\">
    <div class=\"col-md-12\">
        <div class=\"characters-count\">
            <label class=\"control-label\" for=\"\" data-toggle=\"tooltip\" data-container=\"body\" data-placement=\"top\" title=\"\" data-original-title=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.form.nbcharacter.infobox"), "html", null, true);
        yield "\">
                ";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.form.nbcharacter.counter"), "html", null, true);
        yield "
                <span size=\"sm\" class=\"label label-gray\" id=\"sms_nb_char\">0</span>
            </label>
        </div>
        ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "message", [], "any", false, false, false, 28), 'row');
        yield "
        <i class=\"text-secondary\">";
        // line 29
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.token.dropdown.hint"));
        yield "</i>

    </div>
</div>
";
        yield from [];
    }

    // line 35
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_rightFormContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 36, $this->source); })()), "category", [], "any", false, false, false, 36), 'row');
        yield "
";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 37, $this->source); })()), "projects", [], "any", false, false, false, 37), 'row');
        yield "
";
        // line 38
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "language", [], "any", false, false, false, 38), 'row');
        yield "
";
        // line 39
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 39, $this->source); })()), "translationParentSelector", [], "any", false, false, false, 39), 'row');
        yield "
";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), "isPublished", [], "any", false, false, false, 40), 'row', ["attr" => ["data-none" => "mautic.core.form.sending_paused", "data-start" => "mautic.core.form.sending_on_scheduled_start", "data-both" => "mautic.core.form.sending_during_scheduled_period", "data-end" => "mautic.core.form.available_until_scheduled_end"]]);
        // line 47
        yield "

<div id=\"leadList\"";
        // line 49
        if (("template" == (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 49, $this->source); })()))) {
            yield " class=\"hide\"";
        }
        yield ">
    ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 50, $this->source); })()), "lists", [], "any", false, false, false, 50), 'row');
        yield "
    ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 51, $this->source); })()), "publishUp", [], "any", false, false, false, 51), 'row', ["label" => "mautic.core.form.sending.start_at"]);
        yield "
    ";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 52, $this->source); })()), "publishDown", [], "any", false, false, false, 52), 'row', ["label" => "mautic.core.form.sending.stop_at"]);
        yield "
</div>

<div class=\"hide\">
    ";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), 'rest');
        yield "
</div>

";
        // line 59
        if ((((( !array_key_exists("updateSelect", $context) || Twig\Extension\CoreExtension::testEmpty((isset($context["updateSelect"]) || array_key_exists("updateSelect", $context) ? $context["updateSelect"] : (function () { throw new RuntimeError('Variable "updateSelect" does not exist.', 59, $this->source); })()))) &&  !(isset($context["isExisting"]) || array_key_exists("isExisting", $context) ? $context["isExisting"] : (function () { throw new RuntimeError('Variable "isExisting" does not exist.', 59, $this->source); })())) &&  !$this->extensions['Mautic\CoreBundle\Twig\Extension\FormExtension']->containsErrors((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 59, $this->source); })()))) || Twig\Extension\CoreExtension::testEmpty((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 59, $this->source); })())))) {
            // line 60
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/form_selecttype.html.twig", ["item" =>             // line 62
(isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 62, $this->source); })()), "mauticLang" => ["newListSms" => "mautic.sms.type.list.header", "newTemplateSms" => "mautic.sms.type.template.header"], "typePrefix" => "sms", "cancelUrl" => "mautic_sms_index", "header" => "mautic.sms.type.header", "typeOneHeader" => "mautic.sms.type.template.header", "typeOnePictogram" => "process--automation", "typeOneTag" => "mautic.sms.type.template.tag", "typeOneDifferences" => ["mautic.sms.type.template.differences.1st", "mautic.sms.type.template.differences.2nd", "mautic.sms.type.template.differences.3rd", "mautic.sms.type.template.differences.4th", "mautic.sms.type.template.differences.5th"], "typeOneOnClick" => "Mautic.selectSmsType(\x27template\x27);", "typeTwoHeader" => "mautic.sms.type.list.header", "typeTwoTag" => "mautic.sms.type.list.tag", "typeTwoPictogram" => "chart--pie", "typeTwoDifferences" => ["mautic.sms.type.list.differences.1st", "mautic.sms.type.list.differences.2nd", "mautic.sms.type.list.differences.3rd", "mautic.sms.type.list.differences.4th", "mautic.sms.type.list.differences.5th"], "typeTwoOnClick" => "Mautic.selectSmsType(\x27list\x27);"]);
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticSms/Sms/form.html.twig";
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
        return array (  180 => 62,  179 => 60,  177 => 59,  171 => 56,  164 => 52,  160 => 51,  156 => 50,  150 => 49,  146 => 47,  144 => 40,  140 => 39,  136 => 38,  132 => 37,  128 => 36,  121 => 35,  111 => 29,  107 => 28,  100 => 24,  96 => 23,  86 => 16,  82 => 14,  75 => 13,  64 => 6,  59 => 1,  57 => 11,  55 => 10,  53 => 9,  51 => 8,  49 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticSms/Sms/form.html.twig", "/var/www/html/mautic/app/bundles/SmsBundle/Resources/views/Sms/form.html.twig");
    }
}
