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

/* @MauticEmail/Action/email.html.twig */
class __TwigTemplate_58d89970cf2943468dddb4b66c47bd12 extends Template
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
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 4), "email", [], "any", true, true, false, 4) && $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("email:emails:view"))) {
                // line 5
                yield "        <!-- Email to send to contact -->
        ";
                // line 6
                $context["email"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntity("Mautic\\EmailBundle\\Entity\\Email", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 6, $this->source); })()), "properties", [], "any", false, false, false, 6), "email", [], "any", false, false, false, 6));
                // line 7
                yield "        ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 7)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                 // line 9
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 9, $this->source); })()), "name", [], "any", false, false, false, 9), "icon" => "ri-mail-line", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 12
(isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 12, $this->source); })()), "properties", [], "any", false, false, false, 12), "email", [], "any", false, false, false, 12)]), "target" => "_blank"]]]]));
                // line 17
                yield "    ";
            }
            // line 18
            yield "
    ";
            // line 19
            if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 19), "useremail", [], "any", true, true, false, 19) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 19), "useremail", [], "any", false, true, false, 19), "email", [], "any", true, true, false, 19)) && $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("email:emails:view"))) {
                // line 20
                yield "        <!-- Email to send to user -->
        ";
                // line 21
                $context["email"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntity("Mautic\\EmailBundle\\Entity\\Email", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 21, $this->source); })()), "properties", [], "any", false, false, false, 21), "useremail", [], "any", false, false, false, 21), "email", [], "any", false, false, false, 21));
                // line 22
                yield "        ";
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 22)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                 // line 24
(isset($context["email"]) || array_key_exists("email", $context) ? $context["email"] : (function () { throw new RuntimeError('Variable "email" does not exist.', 24, $this->source); })()), "name", [], "any", false, false, false, 24), "icon" => "ri-mail-line", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_email_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,                 // line 27
(isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 27, $this->source); })()), "properties", [], "any", false, false, false, 27), "useremail", [], "any", false, false, false, 27), "email", [], "any", false, false, false, 27)]), "target" => "_blank"]]]]));
                // line 32
                yield "    ";
            }
            // line 33
            yield "
    ";
            // line 34
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 34), "user_id", [], "any", true, true, false, 34) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 34, $this->source); })()), "properties", [], "any", false, false, false, 34), "user_id", [], "any", false, false, false, 34)))) {
                // line 35
                yield "        <!-- Send email to users -->
        ";
                // line 36
                $context["users"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntities("Mautic\\UserBundle\\Entity\\User", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 36, $this->source); })()), "properties", [], "any", false, false, false, 36), "user_id", [], "any", false, false, false, 36));
                // line 37
                yield "        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 37, $this->source); })()));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
                    // line 38
                    yield "            ";
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["user"], "firstName", [], "any", true, true, false, 38)) {
                        // line 39
                        yield "                ";
                        if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("user:users:edit")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 40
                            yield "                    ";
                            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 40)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                             // line 42
$context["user"], "firstName", [], "any", false, false, false, 42), "icon" => "ri-account-circle-line", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_user_action", ["objectAction" => "edit", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                             // line 45
$context["user"], "id", [], "any", false, false, false, 45)]), "target" => "_blank"]]]]));
                            // line 50
                            yield "                ";
                        } else {
                            // line 51
                            yield "                    ";
                            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 51)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                             // line 53
$context["user"], "firstName", [], "any", false, false, false, 53), "icon" => "ri-account-circle-line"]]]));
                            // line 57
                            yield "                ";
                        }
                        // line 58
                        yield "            ";
                    }
                    // line 59
                    yield "        ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['user'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 60
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 1
        $this->parent = $this->load("@MauticForm/Action/base_form_action.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 63
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_label(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 64
        yield "    ";
        yield (isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 64, $this->source); })());
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticEmail/Action/email.html.twig";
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
        return array (  166 => 64,  159 => 63,  154 => 1,  149 => 60,  135 => 59,  132 => 58,  129 => 57,  127 => 53,  125 => 51,  122 => 50,  120 => 45,  119 => 42,  117 => 40,  114 => 39,  111 => 38,  93 => 37,  91 => 36,  88 => 35,  86 => 34,  83 => 33,  80 => 32,  78 => 27,  77 => 24,  75 => 22,  73 => 21,  70 => 20,  68 => 19,  65 => 18,  62 => 17,  60 => 12,  59 => 9,  57 => 7,  55 => 6,  52 => 5,  49 => 4,  47 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticEmail/Action/email.html.twig", "/var/www/html/mautic/app/bundles/EmailBundle/Resources/views/Action/email.html.twig");
    }
}
