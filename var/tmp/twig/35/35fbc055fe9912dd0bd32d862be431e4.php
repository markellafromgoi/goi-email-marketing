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

/* @MauticProject/Modules/projects.html.twig */
class __TwigTemplate_923e438bad8586feef7be21d555a4cbd extends Template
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
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 1, $this->source); })()), "projects", [], "any", false, false, false, 1))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "<div class=\"project-group d-inline-flex gap-3 mb-xs\">
";
            // line 3
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 3, $this->source); })()), "projects", [], "any", false, false, false, 3));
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
            foreach ($context['_seq'] as $context["_key"] => $context["project"]) {
                // line 4
                yield "
    ";
                // line 5
                $context["projectPopover"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 6
                    yield "        <header class=\"project-popover__header mt-xs\">
            <span class=\"project-popover__icon\" aria-hidden=\"true\"><i class=\"ri-archive-stack-line\"></i></span>
            <h2 class=\"project-popover__title type-heading-02 text-interactive\">";
                    // line 8
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, $context["project"], "name", [], "any", false, false, false, 8)), "html", null, true);
                    yield "</h2>
        </header>

        <div class=\"project-popover__meta mb-md\">
            ";
                    // line 12
                    if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["project"], "dateModified", [], "any", false, false, false, 12))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 13
                        yield "                <span class=\"project-popover__meta-text type-label-01 text-secondary\">
                    ";
                        // line 14
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.popover.updated.on", ["%date%" => $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["project"], "dateModified", [], "any", false, false, false, 14), "date", [], "any", false, false, false, 14))]), "html", null, true);
                        yield "
                </span>
            ";
                    }
                    // line 17
                    yield "        </div>

        <p class=\"project-popover__description type-body-compact-01 mb-md\">
            ";
                    // line 20
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, $context["project"], "description", [], "any", false, false, false, 20)), 0, 150) . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["project"], "description", [], "any", false, false, false, 20)) > 150)) ? ("...") : (""))), "html", null, true);
                    yield "
        </p>

        <div class=\"project-popover__actions\">
            ";
                    // line 24
                    $context["buttons"] = [];
                    // line 25
                    yield "            
            ";
                    // line 26
                    if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("project:project:view")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 27
                        yield "                ";
                        $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 27, $this->source); })()), [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.popover.view.details"), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 30
$context["project"], "id", [], "any", false, false, false, 30)]), "icon" => "ri-arrow-right-line", "variant" => "tertiary", "size" => "sm", "wide" => true, "attributes" => ["class" => "project-popover__action mb-xs"]]]);
                        // line 40
                        yield "            ";
                    }
                    // line 41
                    yield "            
            ";
                    // line 42
                    if ((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("project:project:edit")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 43
                        yield "                ";
                        $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 43, $this->source); })()), [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.popover.edit"), "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "edit", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 46
$context["project"], "id", [], "any", false, false, false, 46)]), "icon" => "ri-edit-line", "variant" => "tertiary", "size" => "sm", "wide" => true, "attributes" => ["class" => "project-popover__action ml-0"]]]);
                        // line 56
                        yield "            ";
                    }
                    // line 57
                    yield "            
            ";
                    // line 58
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 58, $this->source); })())) > 0)) {
                        // line 59
                        yield "                ";
                        yield from $this->load("@MauticCore/Helper/button.html.twig", 59)->unwrap()->yield(CoreExtension::merge($context, ["buttons" =>                         // line 60
(isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 60, $this->source); })())]));
                        // line 62
                        yield "            ";
                    }
                    // line 63
                    yield "        </div>

        <footer class=\"project-popover__footer type-label-01 text-placeholder mt-lg\">
            <span class=\"project-popover__footer-text\">";
                    // line 66
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.popover.footer.label"), "html", null, true);
                    yield "</span>
        </footer>
    ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 69
                yield "
        <div class=\"project-popover\" data-toggle=\"popover\" data-content=\x27";
                // line 70
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["projectPopover"]) || array_key_exists("projectPopover", $context) ? $context["projectPopover"] : (function () { throw new RuntimeError('Variable "projectPopover" does not exist.', 70, $this->source); })()), "html", null, true);
                yield "\x27 data-html=\"true\" data-container=\"body\" data-placement=\"bottom\" data-trigger=\"hover\" data-delay=\x27{\"show\": 300, \"hide\": 2000}\x27>
            ";
                // line 71
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 71)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                 // line 74
$context["project"], "name", [], "any", false, false, false, 74), "color" => "brand", "size" => "sm"]]]));
                // line 80
                yield "        </div>
        ";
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
            unset($context['_seq'], $context['_key'], $context['project'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 82
            yield "</div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticProject/Modules/projects.html.twig";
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
        return array (  178 => 82,  163 => 80,  161 => 74,  160 => 71,  156 => 70,  153 => 69,  146 => 66,  141 => 63,  138 => 62,  136 => 60,  134 => 59,  132 => 58,  129 => 57,  126 => 56,  124 => 46,  122 => 43,  120 => 42,  117 => 41,  114 => 40,  112 => 30,  110 => 27,  108 => 26,  105 => 25,  103 => 24,  96 => 20,  91 => 17,  85 => 14,  82 => 13,  80 => 12,  73 => 8,  69 => 6,  67 => 5,  64 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticProject/Modules/projects.html.twig", "/var/www/html/mautic/app/bundles/ProjectBundle/Resources/views/Modules/projects.html.twig");
    }
}
