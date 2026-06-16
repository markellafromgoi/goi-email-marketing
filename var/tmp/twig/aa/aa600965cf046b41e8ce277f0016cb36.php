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

/* @MauticForm/Action/base_form_action.html.twig */
class __TwigTemplate_06704c98749fd1c3efb2ef8d4381da79 extends Template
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
            'panel_classes' => [$this, 'block_panel_classes'],
            'content' => [$this, 'block_content'],
            'action_label' => [$this, 'block_action_label'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 10
        yield "
<div class=\"mauticform-row pa-0 panel ";
        // line 11
        yield from $this->unwrap()->yieldBlock('panel_classes', $context, $blocks);
        yield "\" id=\"mauticform_action_";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 11, $this->source); })()), "html", null, true);
        yield "\">
    <div class=\"panel-body\">
        ";
        // line 13
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 31
        yield "    </div>

    ";
        // line 33
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim(        $this->unwrap()->renderBlock("action_label", $context, $blocks)))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 34
            yield "        <div class=\"d-flex panel-footer as-stretch gap-3 ai-center\">
            ";
            // line 35
            yield from $this->unwrap()->yieldBlock('action_label', $context, $blocks);
            // line 36
            yield "        </div>
    ";
        }
        // line 38
        yield "</div>

";
        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_panel_classes(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 13
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 14
        yield "            ";
        if (array_key_exists("inForm", $context)) {
            // line 15
            yield "                ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Builder/_actions.html.twig", ["id" =>             // line 16
(isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 16, $this->source); })()), "route" => "mautic_formaction_action", "actionType" => "action", "formId" =>             // line 19
(isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 19, $this->source); })())]);
            // line 20
            yield "
            ";
        }
        // line 22
        yield "
            <a data-toggle=\"ajaxmodal\" data-target=\"#formComponentModal\" href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_formaction_action", ["objectAction" => "edit", "objectId" => (isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 23, $this->source); })()), "formId" => (isset($context["formId"]) || array_key_exists("formId", $context) ? $context["formId"] : (function () { throw new RuntimeError('Variable "formId" does not exist.', 23, $this->source); })())]), "html", null, true);
        yield "\">
                <span class=\"action-label\">";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 24, $this->source); })()), "name", [], "any", false, false, false, 24), "html", null, true);
        yield "</span>
            </a>

            ";
        // line 27
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 27, $this->source); })()), "description", [], "any", false, false, false, 27))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 28
            yield "                <span class=\"action-descr\">";
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 28, $this->source); })()), "description", [], "any", false, false, false, 28));
            yield "</span>
            ";
        }
        // line 30
        yield "        ";
        yield from [];
    }

    // line 35
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_label(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Action/base_form_action.html.twig";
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
        return array (  134 => 35,  129 => 30,  123 => 28,  121 => 27,  115 => 24,  111 => 23,  108 => 22,  104 => 20,  102 => 19,  101 => 16,  99 => 15,  96 => 14,  89 => 13,  79 => 11,  72 => 38,  68 => 36,  66 => 35,  63 => 34,  61 => 33,  57 => 31,  55 => 13,  48 => 11,  45 => 10,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Action/base_form_action.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Action/base_form_action.html.twig");
    }
}
