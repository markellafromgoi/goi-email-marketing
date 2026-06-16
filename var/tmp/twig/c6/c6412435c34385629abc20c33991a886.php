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

/* @MauticForm/Action/form_email.html.twig */
class __TwigTemplate_b38a7a47e4b7f47eae0baaf2cc837c23 extends Template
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
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 4), "copy_lead", [], "any", true, true, false, 4) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 4, $this->source); })()), "properties", [], "any", false, false, false, 4), "copy_lead", [], "any", false, false, false, 4) == 1))) {
                // line 5
                yield "        <!-- Send to contact -->
        ";
                // line 6
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 6)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.form.send_to_contact", "color" => "blue", "icon" => "ri-mail-send-fill"]]]));
                // line 13
                yield "    ";
            }
            // line 14
            yield "
    ";
            // line 15
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 15), "set_replyto", [], "any", true, true, false, 15) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 15, $this->source); })()), "properties", [], "any", false, false, false, 15), "set_replyto", [], "any", false, false, false, 15) == 1))) {
                // line 16
                yield "        <!-- Reply to contact -->
        ";
                // line 17
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 17)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.form.reply_to_contact", "color" => "blue", "icon" => "ri-reply-fill"]]]));
                // line 24
                yield "    ";
            }
            // line 25
            yield "
    ";
            // line 26
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 26), "email_to_owner", [], "any", true, true, false, 26) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 26, $this->source); })()), "properties", [], "any", false, false, false, 26), "email_to_owner", [], "any", false, false, false, 26) == 1))) {
                // line 27
                yield "        <!-- Send to owner -->
        ";
                // line 28
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 28)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.form.send_to_owner", "color" => "blue", "icon" => "ri-mail-send-fill"]]]));
                // line 35
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 1
        $this->parent = $this->load("@MauticForm/Action/base_form_action.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 38
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_label(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 39
        yield "    ";
        yield (isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 39, $this->source); })());
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Action/form_email.html.twig";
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
        return array (  100 => 39,  93 => 38,  88 => 1,  83 => 35,  81 => 28,  78 => 27,  76 => 26,  73 => 25,  70 => 24,  68 => 17,  65 => 16,  63 => 15,  60 => 14,  57 => 13,  55 => 6,  52 => 5,  49 => 4,  47 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Action/form_email.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Action/form_email.html.twig");
    }
}
