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

/* @MauticLead/Action/points.html.twig */
class __TwigTemplate_ece31734b1e15310766065211bb89c59 extends Template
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
            'action_label' => [$this, 'block_action_label'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@MauticForm/Action/base_form_action.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        $context["footerContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 4
            yield "    ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 4), "score", [], "any", true, true, false, 4)) {
                // line 5
                yield "        <!-- Add to company points -->
        ";
                // line 6
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 6)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.change_points_by", ["%value%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 8
(isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 8, $this->source); })()), "properties", [], "any", false, false, false, 8), "score", [], "any", false, false, false, 8)]), "color" => (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 9
(isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 9, $this->source); })()), "properties", [], "any", false, false, false, 9), "score", [], "any", false, false, false, 9) < 0)) ? ("red") : ((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 9, $this->source); })()), "properties", [], "any", false, false, false, 9), "score", [], "any", false, false, false, 9) == 0)) ? ("warm-gray") : ("green")))), "icon" => "ri-bar-chart-2-fill"]]]));
                // line 13
                yield "    ";
            }
            // line 14
            yield "
    ";
            // line 15
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 15), "points", [], "any", true, true, false, 15)) {
                // line 16
                yield "        <!-- Add to contact points -->
        ";
                // line 17
                $context["operatorKey"] = ("mautic.lead.lead.submitaction.operator_" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 17, $this->source); })()), "properties", [], "any", false, false, false, 17), "operator", [], "any", false, false, false, 17));
                // line 18
                yield "        ";
                $context["operatorLabel"] = $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["operatorKey"]) || array_key_exists("operatorKey", $context) ? $context["operatorKey"] : (function () { throw new RuntimeError('Variable "operatorKey" does not exist.', 18, $this->source); })()));
                // line 19
                yield "
        ";
                // line 20
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 20), "group", [], "any", true, true, false, 20)) {
                    // line 21
                    yield "            ";
                    $context["pointGroup"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntity("Mautic\\PointBundle\\Entity\\Group", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 21, $this->source); })()), "properties", [], "any", false, false, false, 21), "group", [], "any", false, false, false, 21));
                    // line 22
                    yield "            ";
                    $context["groupName"] = (((($tmp = (isset($context["pointGroup"]) || array_key_exists("pointGroup", $context) ? $context["pointGroup"] : (function () { throw new RuntimeError('Variable "pointGroup" does not exist.', 22, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["pointGroup"]) || array_key_exists("pointGroup", $context) ? $context["pointGroup"] : (function () { throw new RuntimeError('Variable "pointGroup" does not exist.', 22, $this->source); })()), "name", [], "any", false, false, false, 22)) : (""));
                    // line 23
                    yield "        ";
                } else {
                    // line 24
                    yield "            ";
                    $context["groupName"] = "";
                    // line 25
                    yield "        ";
                }
                // line 26
                yield "
        ";
                // line 27
                $context["label"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.points.operation", ["%operator%" =>                 // line 28
(isset($context["operatorLabel"]) || array_key_exists("operatorLabel", $context) ? $context["operatorLabel"] : (function () { throw new RuntimeError('Variable "operatorLabel" does not exist.', 28, $this->source); })()), "%points%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 29
(isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 29, $this->source); })()), "properties", [], "any", false, false, false, 29), "points", [], "any", false, false, false, 29), "%group%" =>                 // line 30
(isset($context["groupName"]) || array_key_exists("groupName", $context) ? $context["groupName"] : (function () { throw new RuntimeError('Variable "groupName" does not exist.', 30, $this->source); })())]));
                // line 32
                yield "
        ";
                // line 33
                $context["color"] = ((CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 33, $this->source); })()), "properties", [], "any", false, false, false, 33), "operator", [], "any", false, false, false, 33), ["plus", "times"])) ? ("green") : ("red"));
                // line 34
                yield "
        ";
                // line 35
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 35)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" =>                 // line 38
(isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 38, $this->source); })()), "icon" => "ri-bar-chart-2-fill", "color" =>                 // line 40
(isset($context["color"]) || array_key_exists("color", $context) ? $context["color"] : (function () { throw new RuntimeError('Variable "color" does not exist.', 40, $this->source); })())]]]));
                // line 44
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 1
        $this->parent = $this->load("@MauticForm/Action/base_form_action.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 47
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_label(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 48
        yield "    ";
        yield (isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 48, $this->source); })());
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Action/points.html.twig";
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
        return array (  132 => 48,  125 => 47,  120 => 1,  115 => 44,  113 => 40,  112 => 38,  111 => 35,  108 => 34,  106 => 33,  103 => 32,  101 => 30,  100 => 29,  99 => 28,  98 => 27,  95 => 26,  92 => 25,  89 => 24,  86 => 23,  83 => 22,  80 => 21,  78 => 20,  75 => 19,  72 => 18,  70 => 17,  67 => 16,  65 => 15,  62 => 14,  59 => 13,  57 => 9,  56 => 8,  55 => 6,  52 => 5,  49 => 4,  47 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Action/points.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Action/points.html.twig");
    }
}
