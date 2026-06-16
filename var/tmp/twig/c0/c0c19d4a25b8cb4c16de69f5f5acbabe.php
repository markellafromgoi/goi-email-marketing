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

/* @MauticLead/Import/progress.html.twig */
class __TwigTemplate_6ed90950ca1fb33b62b855031c03ed84 extends Template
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
            'headerTitle' => [$this, 'block_headerTitle'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 13
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 13);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 15
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "leadImport";
        yield from [];
    }

    // line 17
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.leads", ["%object%" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["objectName"]) || array_key_exists("objectName", $context) ? $context["objectName"] : (function () { throw new RuntimeError('Variable "objectName" does not exist.', 18, $this->source); })()))]), "html", null, true);
        yield "
";
        yield from [];
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 22
        $context["object"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 22, $this->source); })()), "request", [], "any", false, false, false, 22), "get", ["object", "contacts"], "method", false, false, false, 22);
        // line 23
        $context["objectName"] = $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["objectName"]) || array_key_exists("objectName", $context) ? $context["objectName"] : (function () { throw new RuntimeError('Variable "objectName" does not exist.', 23, $this->source); })()));
        // line 24
        $context["percent"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["progress"]) || array_key_exists("progress", $context) ? $context["progress"] : (function () { throw new RuntimeError('Variable "progress" does not exist.', 24, $this->source); })()), "toPercent", [], "any", false, false, false, 24);
        // line 25
        $context["id"] = (((($tmp = (isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("leadImportProgressComplete") : ("leadImportProgress"));
        // line 26
        $context["header"] = (((($tmp = (isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("mautic.lead.import.success") : ("mautic.lead.import.donotleave"));
        // line 27
        yield "
<div class=\"row ma-lg animation--slide-in-right\" id=\"";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 28, $this->source); })()), "html", null, true);
        yield "\">
    <div class=\"col-sm-offset-3 col-sm-6 text-center\">
        <div class=\"row mb-lg\">
            ";
        // line 31
        if ((($tmp =  !(isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 31, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 32
            yield "            <div class=\"col-md-12 ai-start\">
                ";
            // line 33
            yield from $this->load("@MauticCore/Components/pictogram.html.twig", 33)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "data--processing", "size" => 64]));
            // line 37
            yield "                <h2 class=\"mt-lg pb-sm text-left\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["header"]) || array_key_exists("header", $context) ? $context["header"] : (function () { throw new RuntimeError('Variable "header" does not exist.', 37, $this->source); })()), ["object" => (isset($context["object"]) || array_key_exists("object", $context) ? $context["object"] : (function () { throw new RuntimeError('Variable "object" does not exist.', 37, $this->source); })())]), "html", null, true);
            yield "</h2>
                <div class=\"row-no-gutters\">
                    <span class=\"text-secondary\">";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.inprogress"), "html", null, true);
            yield "</span>
                </div>
            </div>
            ";
        } else {
            // line 43
            yield "            <div class=\"col-md-8 ai-start\">
                ";
            // line 44
            yield from $this->load("@MauticCore/Components/pictogram.html.twig", 44)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "data--storage", "size" => 64]));
            // line 48
            yield "                <h2 class=\"mt-lg pb-sm text-left\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["header"]) || array_key_exists("header", $context) ? $context["header"] : (function () { throw new RuntimeError('Variable "header" does not exist.', 48, $this->source); })()), ["object" => (isset($context["object"]) || array_key_exists("object", $context) ? $context["object"] : (function () { throw new RuntimeError('Variable "object" does not exist.', 48, $this->source); })())]), "html", null, true);
            yield "</h2>
                <div class=\"row-no-gutters ai-center gap-sm\">
                    ";
            // line 50
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 50)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => (((CoreExtension::getAttribute($this->env, $this->source,             // line 52
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 52, $this->source); })()), "object", [], "any", false, false, false, 52) == "lead")) ? ("mautic.lead.leads") : ((((CoreExtension::getAttribute($this->env, $this->source,             // line 53
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 53, $this->source); })()), "object", [], "any", false, false, false, 53) == "company")) ? ("mautic.company.company") : (Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,             // line 54
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 54, $this->source); })()), "object", [], "any", false, false, false, 54)))))), "icon" => (((CoreExtension::getAttribute($this->env, $this->source,             // line 55
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 55, $this->source); })()), "object", [], "any", false, false, false, 55) == "lead")) ? ("ri-user-6-line") : ((((CoreExtension::getAttribute($this->env, $this->source,             // line 56
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 56, $this->source); })()), "object", [], "any", false, false, false, 56) == "company")) ? ("ri-building-2-line") : ("ri-shapes")))), "color" => "green"]]]));
            // line 61
            yield "                    <span class=\"text-secondary\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.now"), "html", null, true);
            yield "</span>
                </div>
            </div>
            <div class=\"col-md-4 ai-end jc-center\">
                
            </div>
            ";
        }
        // line 68
        yield "        </div>
        <div class=\"row\">
            <div class=\"panel\">
            <div class=\"panel-heading mt-sm\">
                <div class=\"progress mt-lg\" style=\"height:4px;\">
                    <div class=\"progress-bar-import progress-bar ";
        // line 73
        if ((($tmp =  !(isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 73, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "active";
        }
        yield " bg-";
        if ((($tmp = (isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 73, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "success";
        }
        yield "\"
                        role=\"progressbar\" aria-valuenow=\"";
        // line 74
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["progress"]) || array_key_exists("progress", $context) ? $context["progress"] : (function () { throw new RuntimeError('Variable "progress" does not exist.', 74, $this->source); })()), "done", [], "any", false, false, false, 74), "html", null, true);
        yield "\" aria-valuemin=\"0\"
                        aria-valuemax=\"";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["progress"]) || array_key_exists("progress", $context) ? $context["progress"] : (function () { throw new RuntimeError('Variable "progress" does not exist.', 75, $this->source); })()), "total", [], "any", false, false, false, 75), "html", null, true);
        yield "\" style=\"width: ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["percent"]) || array_key_exists("percent", $context) ? $context["percent"] : (function () { throw new RuntimeError('Variable "percent" does not exist.', 75, $this->source); })()), "html", null, true);
        yield "%; height: 4px;\"><span
                            class=\"sr-only\">";
        // line 76
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["percent"]) || array_key_exists("percent", $context) ? $context["percent"] : (function () { throw new RuntimeError('Variable "percent" does not exist.', 76, $this->source); })()), "html", null, true);
        yield "%</span>
                    </div>
                </div>

            </div>
            <div class=\"panel-body\">
                ";
        // line 82
        if ((($tmp = (isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 82, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 83
            yield "                <h4 class=\"mb-md text-left fw-sb\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.segments.contacts.imported_database"), "html", null, true);
            yield "</h4>
                <div class=\"row-no-gutters jc-space-between ai-center mb-sm\">
                    <span class=\"d-flex ai-center gap-xs\"><i class=\"ri-add-box-fill ri-lg\"></i>";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.stats.created"), "html", null, true);
            yield "</span>
                    ";
            // line 86
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 86)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,             // line 88
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 88, $this->source); })()), "insertedCount", [], "any", false, false, false, 88), "color" => "warm-gray", "size" => "sm"]]]));
            // line 93
            yield "                </div>
                <div class=\"row-no-gutters jc-space-between ai-center mb-sm\">
                    <span class=\"d-flex ai-center gap-xs\"><i class=\"ri-refresh-fill ri-lg\"></i>";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.stats.merged"), "html", null, true);
            yield "</span>
                    ";
            // line 96
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 96)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,             // line 98
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 98, $this->source); })()), "updatedCount", [], "any", false, false, false, 98), "color" => "warm-gray", "size" => "sm"]]]));
            // line 103
            yield "                </div>
                <div class=\"row-no-gutters jc-space-between ai-center mb-sm\">
                    <span class=\"d-flex ai-center gap-xs\"><i class=\"ri-checkbox-fill ri-lg\"></i>";
            // line 105
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.stats.ignored"), "html", null, true);
            yield "</span>
                    ";
            // line 106
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 106)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,             // line 108
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 108, $this->source); })()), "ignoredCount", [], "any", false, false, false, 108), "color" => "warm-gray", "size" => "sm"]]]));
            // line 113
            yield "                </div>
                <div class=\"row-no-gutters\">
                    <div class=\"col-xs-12 mt-lg\">
                        ";
            // line 116
            $context["tileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 117
                yield "                            <div class=\"d-flex jc-space-between\">
                                <div class=\"row-no-gutters fw-nowrap gap-xs ai-center\">
                                    <i class=\"ri-file-list-line ri-lg\"></i>
                                    <h5>
                                        ";
                // line 121
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 121, $this->source); })()), "name", [], "method", false, false, false, 121)) > 40)) {
                    // line 122
                    yield "                                            <span data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 122, $this->source); })()), "name", [], "method", false, false, false, 122), "html", null, true);
                    yield "\">
                                                ";
                    // line 123
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 123, $this->source); })()), "name", [], "method", false, false, false, 123), 0, 40), "html", null, true);
                    yield "...
                                            </span>
                                        ";
                } else {
                    // line 126
                    yield "                                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 126, $this->source); })()), "name", [], "method", false, false, false, 126), "html", null, true);
                    yield "
                                        ";
                }
                // line 128
                yield "                                        <span class=\"small total-count\">(";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["progress"]) || array_key_exists("progress", $context) ? $context["progress"] : (function () { throw new RuntimeError('Variable "progress" does not exist.', 128, $this->source); })()), "total", [], "any", false, false, false, 128), "html", null, true);
                yield ")</span>
                                    </h5>
                                </div>
                                <i class=\"ri-check-line text-success\"></i>
                            </div>
                        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 134
            yield "
                        ";
            // line 135
            yield from $this->load("@MauticCore/Components/tile.html.twig", 135)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" =>             // line 137
(isset($context["tileContent"]) || array_key_exists("tileContent", $context) ? $context["tileContent"] : (function () { throw new RuntimeError('Variable "tileContent" does not exist.', 137, $this->source); })())]));
            // line 139
            yield "                    </div>
                </div>
                <div class=\"row\"><hr></div>
                ";
        }
        // line 143
        yield "            </div>
            ";
        // line 144
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["failedRows"]) || array_key_exists("failedRows", $context) ? $context["failedRows"] : (function () { throw new RuntimeError('Variable "failedRows" does not exist.', 144, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 145
            yield "            <ul class=\"list-group mb-lg\">
                ";
            // line 146
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["failedRows"]) || array_key_exists("failedRows", $context) ? $context["failedRows"] : (function () { throw new RuntimeError('Variable "failedRows" does not exist.', 146, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 147
                yield "                ";
                $context["lineNumber"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "properties", [], "any", false, true, false, 147), "line", [], "any", true, true, false, 147)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "properties", [], "any", false, false, false, 147), "line", [], "any", false, false, false, 147), "N/A")) : ("N/A"));
                // line 148
                yield "                ";
                $context["failure"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "properties", [], "any", false, true, false, 148), "error", [], "any", true, true, false, 148)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "properties", [], "any", false, false, false, 148), "error", [], "any", false, false, false, 148), "N/A")) : ("N/A"));
                // line 149
                yield "                <div class=\"alert alert-danger text-left\">
                    <a target=\"_new\" class=\"text-danger\">(#";
                // line 150
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["lineNumber"]) || array_key_exists("lineNumber", $context) ? $context["lineNumber"] : (function () { throw new RuntimeError('Variable "lineNumber" does not exist.', 150, $this->source); })()), "html", null, true);
                yield ") ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["failure"]) || array_key_exists("failure", $context) ? $context["failure"] : (function () { throw new RuntimeError('Variable "failure" does not exist.', 150, $this->source); })()), "html", null, true);
                yield "</a>
                </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 153
            yield "            </ul>
            ";
        }
        // line 155
        yield "            <div class=\"d-flex gap-1 jc-space-between pa-0\">
                ";
        // line 156
        if ((($tmp =  !(isset($context["complete"]) || array_key_exists("complete", $context) ? $context["complete"] : (function () { throw new RuntimeError('Variable "complete" does not exist.', 156, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 157
            yield "                        ";
            yield from $this->load("@MauticCore/Helper/button.html.twig", 157)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.form.cancel", "variant" => "primary", "danger" => true, "size" => "xl", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["objectAction" => "cancel", "object" =>             // line 164
(isset($context["object"]) || array_key_exists("object", $context) ? $context["object"] : (function () { throw new RuntimeError('Variable "object" does not exist.', 164, $this->source); })())]), "wide" => true, "attributes" => ["data-toggle" => "ajax"]], ["label" => "mautic.lead.import.queue.btn", "variant" => "primary", "size" => "xl", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["objectAction" => "queue", "object" =>             // line 174
(isset($context["object"]) || array_key_exists("object", $context) ? $context["object"] : (function () { throw new RuntimeError('Variable "object" does not exist.', 174, $this->source); })())]), "wide" => true, "attributes" => ["data-toggle" => "ajax", "class" => "ma-0"]]]]));
            // line 183
            yield "                ";
        } else {
            // line 184
            yield "                        ";
            $context["indexRouteParams"] = Twig\Extension\CoreExtension::merge((isset($context["indexRouteParams"]) || array_key_exists("indexRouteParams", $context) ? $context["indexRouteParams"] : (function () { throw new RuntimeError('Variable "indexRouteParams" does not exist.', 184, $this->source); })()), ["search" => (($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.searchcommand.import_id") . ":") . CoreExtension::getAttribute($this->env, $this->source,             // line 185
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 185, $this->source); })()), "id", [], "any", false, false, false, 185))]);
            // line 187
            yield "                        <div class=\"d-flex ai-start\">
                            ";
            // line 188
            yield from $this->load("@MauticCore/Helper/button.html.twig", 188)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.lead.import.import_again", "variant" => "link", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["object" => "contacts", "objectAction" => "new"]), "size" => "xl", "attributes" => ["data-toggle" => "ajax"]], ["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.result.info", ["%import%" => CoreExtension::getAttribute($this->env, $this->source,             // line 200
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 200, $this->source); })()), "name", [], "method", false, false, false, 200)]), "variant" => "link", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,             // line 202
(isset($context["import"]) || array_key_exists("import", $context) ? $context["import"] : (function () { throw new RuntimeError('Variable "import" does not exist.', 202, $this->source); })()), "id", [], "any", false, false, false, 202), "object" => (isset($context["object"]) || array_key_exists("object", $context) ? $context["object"] : (function () { throw new RuntimeError('Variable "object" does not exist.', 202, $this->source); })())]), "size" => "xl", "attributes" => ["data-toggle" => "ajax"]]]]));
            // line 210
            yield "                        </div>
                        ";
            // line 211
            yield from $this->load("@MauticCore/Helper/button.html.twig", 211)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.list.view", ["%objects%" =>             // line 214
(isset($context["objectName"]) || array_key_exists("objectName", $context) ? $context["objectName"] : (function () { throw new RuntimeError('Variable "objectName" does not exist.', 214, $this->source); })())]), "variant" => "secondary", "size" => "xl", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(            // line 217
(isset($context["indexRoute"]) || array_key_exists("indexRoute", $context) ? $context["indexRoute"] : (function () { throw new RuntimeError('Variable "indexRoute" does not exist.', 217, $this->source); })()), (isset($context["indexRouteParams"]) || array_key_exists("indexRouteParams", $context) ? $context["indexRouteParams"] : (function () { throw new RuntimeError('Variable "indexRouteParams" does not exist.', 217, $this->source); })())), "attributes" => ["data-toggle" => "ajax"]]]]));
            // line 224
            yield "                ";
        }
        // line 225
        yield "            </div>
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
        return "@MauticLead/Import/progress.html.twig";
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
        return array (  351 => 225,  348 => 224,  346 => 217,  345 => 214,  344 => 211,  341 => 210,  339 => 202,  338 => 200,  337 => 188,  334 => 187,  332 => 185,  330 => 184,  327 => 183,  325 => 174,  324 => 164,  322 => 157,  320 => 156,  317 => 155,  313 => 153,  302 => 150,  299 => 149,  296 => 148,  293 => 147,  289 => 146,  286 => 145,  284 => 144,  281 => 143,  275 => 139,  273 => 137,  272 => 135,  269 => 134,  258 => 128,  252 => 126,  246 => 123,  241 => 122,  239 => 121,  233 => 117,  231 => 116,  226 => 113,  224 => 108,  223 => 106,  219 => 105,  215 => 103,  213 => 98,  212 => 96,  208 => 95,  204 => 93,  202 => 88,  201 => 86,  197 => 85,  191 => 83,  189 => 82,  180 => 76,  174 => 75,  170 => 74,  160 => 73,  153 => 68,  142 => 61,  140 => 56,  139 => 55,  138 => 54,  137 => 53,  136 => 52,  135 => 50,  129 => 48,  127 => 44,  124 => 43,  117 => 39,  111 => 37,  109 => 33,  106 => 32,  104 => 31,  98 => 28,  95 => 27,  93 => 26,  91 => 25,  89 => 24,  87 => 23,  85 => 22,  78 => 21,  71 => 18,  64 => 17,  53 => 15,  42 => 13,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Import/progress.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Import/progress.html.twig");
    }
}
