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

/* @MauticLead/FormTheme/CustomYesNo/nullable_yesno_button_group_widget.html.twig */
class __TwigTemplate_d3e13a416ca66335e9c97382468a7ffb extends Template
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
            'nullable_yesno_button_group_widget' => [$this, 'block_nullable_yesno_button_group_widget'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('nullable_yesno_button_group_widget', $context, $blocks);
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_nullable_yesno_button_group_widget(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 2
        yield "    ";
        $context["attr"] = Twig\Extension\CoreExtension::merge(((array_key_exists("attr", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["attr"]) || array_key_exists("attr", $context) ? $context["attr"] : (function () { throw new RuntimeError('Variable "attr" does not exist.', 2, $this->source); })()), [])) : ([])), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "vars", [], "any", false, true, false, 2), "attr", [], "any", true, true, false, 2)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 2, $this->source); })()), "vars", [], "any", false, false, false, 2), "attr", [], "any", false, false, false, 2), [])) : ([])));
        // line 3
        yield "    ";
        $context["id"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 3, $this->source); })()), "vars", [], "any", false, false, false, 3), "id", [], "any", false, false, false, 3);
        // line 4
        yield "    ";
        $context["name"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 4, $this->source); })()), "vars", [], "any", false, false, false, 4), "full_name", [], "any", false, false, false, 4);
        // line 5
        yield "    ";
        $context["value"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 5, $this->source); })()), "vars", [], "any", false, false, false, 5), "value", [], "any", false, false, false, 5);
        // line 6
        yield "
    ";
        // line 7
        $context["yes_choice"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 7, $this->source); })()), "vars", [], "any", false, false, false, 7), "choices", [], "any", false, false, false, 7), 1, [], "array", false, false, false, 7);
        // line 8
        yield "    ";
        $context["no_choice"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), "vars", [], "any", false, false, false, 8), "choices", [], "any", false, false, false, 8), 0, [], "array", false, false, false, 8);
        // line 9
        yield "
    <div class=\"btn-group btn-block custom-button-group\" data-toggle=\"buttons\">

        ";
        // line 13
        yield "        <label class=\"btn btn-default";
        if ((( !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 13, $this->source); })()) === null) &&  !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 13, $this->source); })()) === "")) && ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 13, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["no_choice"]) || array_key_exists("no_choice", $context) ? $context["no_choice"] : (function () { throw new RuntimeError('Variable "no_choice" does not exist.', 13, $this->source); })()), "value", [], "any", false, false, false, 13)))) {
            yield " active";
        }
        yield "\">
            <input type=\"radio\"
                   id=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "_";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["no_choice"]) || array_key_exists("no_choice", $context) ? $context["no_choice"] : (function () { throw new RuntimeError('Variable "no_choice" does not exist.', 15, $this->source); })()), "value", [], "any", false, false, false, 15), "html", null, true);
        yield "\"
                   name=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 16, $this->source); })()), "html", null, true);
        yield "\"
                   value=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["no_choice"]) || array_key_exists("no_choice", $context) ? $context["no_choice"] : (function () { throw new RuntimeError('Variable "no_choice" does not exist.', 17, $this->source); })()), "value", [], "any", false, false, false, 17), "html", null, true);
        yield "\"
                   ";
        // line 18
        if ((( !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 18, $this->source); })()) === null) &&  !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 18, $this->source); })()) === "")) && ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 18, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["no_choice"]) || array_key_exists("no_choice", $context) ? $context["no_choice"] : (function () { throw new RuntimeError('Variable "no_choice" does not exist.', 18, $this->source); })()), "value", [], "any", false, false, false, 18)))) {
            yield "checked=\"checked\"";
        }
        // line 19
        yield "                   autocomplete=\"off\"
                   ";
        // line 20
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), (isset($context["attr"]) || array_key_exists("attr", $context) ? $context["attr"] : (function () { throw new RuntimeError('Variable "attr" does not exist.', 20, $this->source); })()), function ($__v__, $__k__) use ($context, $macros) { $context["v"] = $__v__; $context["k"] = $__k__; return !CoreExtension::inFilter((isset($context["k"]) || array_key_exists("k", $context) ? $context["k"] : (function () { throw new RuntimeError('Variable "k" does not exist.', 20, $this->source); })()), ["tooltip", "preaddon", "preaddon_attr", "postaddon_attr", "help_icon"]); }));
        foreach ($context['_seq'] as $context["attrname"] => $context["attrvalue"]) {
            // line 21
            yield "                       ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attrname"], "html", null, true);
            yield "=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attrvalue"], "html", null, true);
            yield "\"
                   ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['attrname'], $context['attrvalue'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 22
        yield ">
            ";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["no_choice"]) || array_key_exists("no_choice", $context) ? $context["no_choice"] : (function () { throw new RuntimeError('Variable "no_choice" does not exist.', 23, $this->source); })()), "label", [], "any", false, false, false, 23)), "html", null, true);
        yield "
        </label>

        ";
        // line 27
        yield "        <label class=\"btn btn-default";
        if ((( !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 27, $this->source); })()) === null) &&  !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 27, $this->source); })()) === "")) && ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 27, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["yes_choice"]) || array_key_exists("yes_choice", $context) ? $context["yes_choice"] : (function () { throw new RuntimeError('Variable "yes_choice" does not exist.', 27, $this->source); })()), "value", [], "any", false, false, false, 27)))) {
            yield " active";
        }
        yield "\">
            <input type=\"radio\"
                   id=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 29, $this->source); })()), "html", null, true);
        yield "_";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["yes_choice"]) || array_key_exists("yes_choice", $context) ? $context["yes_choice"] : (function () { throw new RuntimeError('Variable "yes_choice" does not exist.', 29, $this->source); })()), "value", [], "any", false, false, false, 29), "html", null, true);
        yield "\"
                   name=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 30, $this->source); })()), "html", null, true);
        yield "\"
                   value=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["yes_choice"]) || array_key_exists("yes_choice", $context) ? $context["yes_choice"] : (function () { throw new RuntimeError('Variable "yes_choice" does not exist.', 31, $this->source); })()), "value", [], "any", false, false, false, 31), "html", null, true);
        yield "\"
                   ";
        // line 32
        if ((( !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 32, $this->source); })()) === null) &&  !((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 32, $this->source); })()) === "")) && ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 32, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["yes_choice"]) || array_key_exists("yes_choice", $context) ? $context["yes_choice"] : (function () { throw new RuntimeError('Variable "yes_choice" does not exist.', 32, $this->source); })()), "value", [], "any", false, false, false, 32)))) {
            yield "checked=\"checked\"";
        }
        // line 33
        yield "                   autocomplete=\"off\"
                   ";
        // line 34
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), (isset($context["attr"]) || array_key_exists("attr", $context) ? $context["attr"] : (function () { throw new RuntimeError('Variable "attr" does not exist.', 34, $this->source); })()), function ($__v__, $__k__) use ($context, $macros) { $context["v"] = $__v__; $context["k"] = $__k__; return !CoreExtension::inFilter((isset($context["k"]) || array_key_exists("k", $context) ? $context["k"] : (function () { throw new RuntimeError('Variable "k" does not exist.', 34, $this->source); })()), ["tooltip", "preaddon", "preaddon_attr", "postaddon_attr", "help_icon"]); }));
        foreach ($context['_seq'] as $context["attrname"] => $context["attrvalue"]) {
            // line 35
            yield "                       ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attrname"], "html", null, true);
            yield "=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["attrvalue"], "html", null, true);
            yield "\"
                   ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['attrname'], $context['attrvalue'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 36
        yield ">
            ";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["yes_choice"]) || array_key_exists("yes_choice", $context) ? $context["yes_choice"] : (function () { throw new RuntimeError('Variable "yes_choice" does not exist.', 37, $this->source); })()), "label", [], "any", false, false, false, 37)), "html", null, true);
        yield "
        </label>
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/FormTheme/CustomYesNo/nullable_yesno_button_group_widget.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  179 => 37,  176 => 36,  165 => 35,  161 => 34,  158 => 33,  154 => 32,  150 => 31,  146 => 30,  140 => 29,  132 => 27,  126 => 23,  123 => 22,  112 => 21,  108 => 20,  105 => 19,  101 => 18,  97 => 17,  93 => 16,  87 => 15,  79 => 13,  74 => 9,  71 => 8,  69 => 7,  66 => 6,  63 => 5,  60 => 4,  57 => 3,  54 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/FormTheme/CustomYesNo/nullable_yesno_button_group_widget.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/FormTheme/CustomYesNo/nullable_yesno_button_group_widget.html.twig");
    }
}
