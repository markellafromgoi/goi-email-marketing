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

/* @MauticCore/Modal/search_commands.html.twig */
class __TwigTemplate_b77d88cde83bac1c0661460f50030d58 extends Template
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
        yield "<!-- Search commands modal -->
<div class=\"modal fade\" id=\"searchCommandsModal\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"searchCommandsModalLabel\"
  aria-hidden=\"true\">
  <div class=\"modal-dialog modal-md\" role=\"document\">
    <div class=\"modal-content\">
      <div class=\"modal-header\">
        <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-label=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"), "html", null, true);
        yield "\">
          <span aria-hidden=\"true\">&times;</span>
        </button>
        <p class=\"modal-title\" id=\"searchCommandsModalLabel\">
          ";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.help.searchcommands.title"), "html", null, true);
        yield "
        </p>
      </div>
      <div class=\"modal-body modal-scroll-content\">
        <div class=\"row\">        
          <h4 class=\"fw-sb mb-sm mt-md pi-md\">";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.heading.operators"), "html", null, true);
        yield "</h4>
          <div class=\"text-helper mb-md pi-md\">
            ";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.heading.operators.description"), "html", null, true);
        yield "</div>
          <ul class=\"accordion\" id=\"accordion\" role=\"tablist\" aria-multiselectable=\"true\">
            <!-- General operators -->
            <li class=\"panel\">
              <a role=\"button\" id=\"headingSearchOperators\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
                data-parent=\"#accordion\" href=\"#collapseSearchOperators\" aria-expanded=\"false\"
                aria-controls=\"collapseSearchOperators\">
                <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
                <span class=\"accordion-title\">";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators"), "html", null, true);
        yield "</span>
              </a>

              <div id=\"collapseSearchOperators\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
                aria-labelledby=\"headingSearchOperators\">
                <div class=\"accordion-content\">
                  <p><code>+term</code>: ";
        // line 32
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.exact_term");
        yield "</p>
                  <p><code>!term</code>: ";
        // line 33
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.exclude_terms");
        yield "</p>
                  <p><code>\"phrase\"</code>: ";
        // line 34
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.exact_phrase");
        yield "</p>
                  <p><code>(term1 OR term2)</code>: ";
        // line 35
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.grouping");
        yield "</p>
                  <p><code>term1 OR term2</code>: ";
        // line 36
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.multiple_terms");
        yield "
                  </p>
                  <p><code>%term%</code>: ";
        // line 38
        yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.operators.wildcard");
        yield "</p>
                </div>
              </div>
            </li>
          </ul>

          <h4 class=\"fw-sb mb-sm mt-32 pi-md\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.heading.commands"), "html", null, true);
        yield "</h4>
          <div class=\"text-helper mb-md pi-md\">";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.searchcommands.heading.commands.description"), "html", null, true);
        yield "</div>

          ";
        // line 47
        $context["searchCommands"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\SearchCommandListExtension']->getSearchCommandList();
        // line 48
        yield "
          ";
        // line 49
        $context["commandGroups"] = ["identification" => ["ids", "name", "email"], "interactions" => ["email_sent", "email_read", "email_queued", "email_pending"], "filters" => []];
        // line 54
        yield "
          ";
        // line 55
        $context["specialFormats"] = ["category" => "{category alias}", "ids" => "ID1,ID2", "type" => "{type name}", "lang" => "{lang code}", "common" => "{segment_alias} + {segment_alias} + ...", "email_sent" => "EMAIL_ID", "email_read" => "EMAIL_ID", "email_queued" => "EMAIL_ID", "email_pending" => "EMAIL_ID", "segment" => "{segment_alias}", "campaign" => "CAMPAIGN_ID"];
        // line 68
        yield "
          <ul id=\"specificCommandsAccordion\" class=\"accordion\">
          ";
        // line 70
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["searchCommands"]) || array_key_exists("searchCommands", $context) ? $context["searchCommands"] : (function () { throw new RuntimeError('Variable "searchCommands" does not exist.', 70, $this->source); })()));
        foreach ($context['_seq'] as $context["section"] => $context["commands"]) {
            // line 71
            yield "              ";
            $context["sectionId"] = Twig\Extension\CoreExtension::lower($this->env->getCharset(), Twig\Extension\CoreExtension::replace($context["section"], ["." => "_"]));
            // line 72
            yield "              <li class=\"panel\">
                  <a role=\"button\" id=\"heading";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["sectionId"]) || array_key_exists("sectionId", $context) ? $context["sectionId"] : (function () { throw new RuntimeError('Variable "sectionId" does not exist.', 73, $this->source); })())), "html", null, true);
            yield "\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
                    data-parent=\"#specificCommandsAccordion\" href=\"#collapse";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["sectionId"]) || array_key_exists("sectionId", $context) ? $context["sectionId"] : (function () { throw new RuntimeError('Variable "sectionId" does not exist.', 74, $this->source); })())), "html", null, true);
            yield "\" aria-expanded=\"false\" aria-controls=\"collapse";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["sectionId"]) || array_key_exists("sectionId", $context) ? $context["sectionId"] : (function () { throw new RuntimeError('Variable "sectionId" does not exist.', 74, $this->source); })())), "html", null, true);
            yield "\">
                      <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
                      <span class=\"accordion-title\">";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["section"]), "html", null, true);
            yield "</span>
                  </a>

                  <div id=\"collapse";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["sectionId"]) || array_key_exists("sectionId", $context) ? $context["sectionId"] : (function () { throw new RuntimeError('Variable "sectionId" does not exist.', 79, $this->source); })())), "html", null, true);
            yield "\" class=\"collapse accordion-wrapper\" role=\"tabpanel\" aria-labelledby=\"heading";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["sectionId"]) || array_key_exists("sectionId", $context) ? $context["sectionId"] : (function () { throw new RuntimeError('Variable "sectionId" does not exist.', 79, $this->source); })())), "html", null, true);
            yield "\">
                      <div class=\"accordion-content\">
                          ";
            // line 81
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["commandGroups"]) || array_key_exists("commandGroups", $context) ? $context["commandGroups"] : (function () { throw new RuntimeError('Variable "commandGroups" does not exist.', 81, $this->source); })()));
            foreach ($context['_seq'] as $context["groupName"] => $context["groupCommands"]) {
                // line 82
                yield "                              ";
                if (($context["groupName"] != "filters")) {
                    // line 83
                    yield "                                  ";
                    $context["groupedCommands"] = Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), $context["commands"], function ($__command__) use ($context, $macros) { $context["command"] = $__command__; return CoreExtension::inFilter(Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["command"]) || array_key_exists("command", $context) ? $context["command"] : (function () { throw new RuntimeError('Variable "command" does not exist.', 83, $this->source); })())), ":")), $context["groupCommands"]); });
                    // line 84
                    yield "                              ";
                } else {
                    // line 85
                    yield "                                  ";
                    $context["groupedCommands"] = Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), $context["commands"], function ($__command__) use ($context, $macros) { $context["command"] = $__command__; return (!CoreExtension::inFilter(Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["command"]) || array_key_exists("command", $context) ? $context["command"] : (function () { throw new RuntimeError('Variable "command" does not exist.', 85, $this->source); })())), ":")), CoreExtension::getAttribute($this->env, $this->source, (isset($context["commandGroups"]) || array_key_exists("commandGroups", $context) ? $context["commandGroups"] : (function () { throw new RuntimeError('Variable "commandGroups" does not exist.', 85, $this->source); })()), "identification", [], "any", false, false, false, 85)) && !CoreExtension::inFilter(Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["command"]) || array_key_exists("command", $context) ? $context["command"] : (function () { throw new RuntimeError('Variable "command" does not exist.', 85, $this->source); })())), ":")), CoreExtension::getAttribute($this->env, $this->source, (isset($context["commandGroups"]) || array_key_exists("commandGroups", $context) ? $context["commandGroups"] : (function () { throw new RuntimeError('Variable "commandGroups" does not exist.', 85, $this->source); })()), "interactions", [], "any", false, false, false, 85))); });
                    // line 86
                    yield "                              ";
                }
                // line 87
                yield "
                              ";
                // line 88
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["groupedCommands"]) || array_key_exists("groupedCommands", $context) ? $context["groupedCommands"] : (function () { throw new RuntimeError('Variable "groupedCommands" does not exist.', 88, $this->source); })())) > 0)) {
                    // line 89
                    yield "                                  <p class=\"fw-b mb-sm mt-md\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("searchcommand.group." . $context["groupName"])), "html", null, true);
                    yield "</p>
                                  ";
                    // line 90
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groupedCommands"]) || array_key_exists("groupedCommands", $context) ? $context["groupedCommands"] : (function () { throw new RuntimeError('Variable "groupedCommands" does not exist.', 90, $this->source); })()));
                    foreach ($context['_seq'] as $context["_key"] => $context["command"]) {
                        // line 91
                        yield "                                      ";
                        $context["commandCode"] = $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["command"]);
                        // line 92
                        yield "                                      ";
                        $context["descriptionKey"] = ($context["command"] . ".description");
                        // line 93
                        yield "                                      ";
                        if (CoreExtension::inFilter(":", (isset($context["commandCode"]) || array_key_exists("commandCode", $context) ? $context["commandCode"] : (function () { throw new RuntimeError('Variable "commandCode" does not exist.', 93, $this->source); })()))) {
                            // line 94
                            yield "                                          ";
                            // line 95
                            yield "                                      ";
                        } else {
                            // line 96
                            yield "                                          ";
                            $context["commandBase"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), (isset($context["commandCode"]) || array_key_exists("commandCode", $context) ? $context["commandCode"] : (function () { throw new RuntimeError('Variable "commandCode" does not exist.', 96, $this->source); })()), " "));
                            // line 97
                            yield "                                          ";
                            if (CoreExtension::inFilter((isset($context["commandBase"]) || array_key_exists("commandBase", $context) ? $context["commandBase"] : (function () { throw new RuntimeError('Variable "commandBase" does not exist.', 97, $this->source); })()), Twig\Extension\CoreExtension::keys((isset($context["specialFormats"]) || array_key_exists("specialFormats", $context) ? $context["specialFormats"] : (function () { throw new RuntimeError('Variable "specialFormats" does not exist.', 97, $this->source); })())))) {
                                // line 98
                                yield "                                              ";
                                $context["commandCode"] = (((isset($context["commandBase"]) || array_key_exists("commandBase", $context) ? $context["commandBase"] : (function () { throw new RuntimeError('Variable "commandBase" does not exist.', 98, $this->source); })()) . ":") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["specialFormats"]) || array_key_exists("specialFormats", $context) ? $context["specialFormats"] : (function () { throw new RuntimeError('Variable "specialFormats" does not exist.', 98, $this->source); })()), (isset($context["commandBase"]) || array_key_exists("commandBase", $context) ? $context["commandBase"] : (function () { throw new RuntimeError('Variable "commandBase" does not exist.', 98, $this->source); })()), [], "array", false, false, false, 98));
                                // line 99
                                yield "                                          ";
                            } else {
                                // line 100
                                yield "                                              ";
                                $context["commandCode"] = ((isset($context["commandCode"]) || array_key_exists("commandCode", $context) ? $context["commandCode"] : (function () { throw new RuntimeError('Variable "commandCode" does not exist.', 100, $this->source); })()) . ":*");
                                // line 101
                                yield "                                          ";
                            }
                            // line 102
                            yield "                                      ";
                        }
                        // line 103
                        yield "                                      <p><code>";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["commandCode"]) || array_key_exists("commandCode", $context) ? $context["commandCode"] : (function () { throw new RuntimeError('Variable "commandCode" does not exist.', 103, $this->source); })()), "html", null, true);
                        yield "</code>: ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["descriptionKey"]) || array_key_exists("descriptionKey", $context) ? $context["descriptionKey"] : (function () { throw new RuntimeError('Variable "descriptionKey" does not exist.', 103, $this->source); })())), "html", null, true);
                        yield "</p>
                                  ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['command'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 105
                    yield "                              ";
                }
                // line 106
                yield "                          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['groupName'], $context['groupCommands'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 107
            yield "                      </div>
                  </div>
              </li>
          ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['section'], $context['commands'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 111
        yield "          </ul>
        </div>
      </div>
    </div>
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
        return "@MauticCore/Modal/search_commands.html.twig";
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
        return array (  276 => 111,  267 => 107,  261 => 106,  258 => 105,  247 => 103,  244 => 102,  241 => 101,  238 => 100,  235 => 99,  232 => 98,  229 => 97,  226 => 96,  223 => 95,  221 => 94,  218 => 93,  215 => 92,  212 => 91,  208 => 90,  203 => 89,  201 => 88,  198 => 87,  195 => 86,  192 => 85,  189 => 84,  186 => 83,  183 => 82,  179 => 81,  172 => 79,  166 => 76,  159 => 74,  155 => 73,  152 => 72,  149 => 71,  145 => 70,  141 => 68,  139 => 55,  136 => 54,  134 => 49,  131 => 48,  129 => 47,  124 => 45,  120 => 44,  111 => 38,  106 => 36,  102 => 35,  98 => 34,  94 => 33,  90 => 32,  81 => 26,  70 => 18,  65 => 16,  57 => 11,  50 => 7,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Modal/search_commands.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Modal/search_commands.html.twig");
    }
}
