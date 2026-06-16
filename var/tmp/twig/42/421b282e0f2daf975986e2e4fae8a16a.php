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

/* @MauticCampaign/Import/progress.html.twig */
class __TwigTemplate_ae3821740938b5bb68632a6eefab0468 extends Template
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
        // line 1
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "campaignImport";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.title"), "html", null, true);
        yield "
";
        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 10
        yield "    ";
        $context["progress"] = (((array_key_exists("importProgress", $context) &&  !(null === $context["importProgress"]))) ? ($context["importProgress"]) : (0));
        // line 11
        yield "    ";
        $context["isComplete"] = ((isset($context["progress"]) || array_key_exists("progress", $context) ? $context["progress"] : (function () { throw new RuntimeError('Variable "progress" does not exist.', 11, $this->source); })()) >= 100);
        // line 12
        yield "    ";
        $context["hasErrors"] = ( !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), ((        // line 13
array_key_exists("importSummary", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["importSummary"]) || array_key_exists("importSummary", $context) ? $context["importSummary"] : (function () { throw new RuntimeError('Variable "importSummary" does not exist.', 13, $this->source); })()), [])) : ([])), function ($__s__) use ($context, $macros) { $context["s"] = $__s__; return ((CoreExtension::getAttribute($this->env, $this->source,         // line 14
($context["s"] ?? null), "update", [], "any", true, true, false, 14) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["s"] ?? null), "update", [], "any", false, true, false, 14), "errors", [], "any", true, true, false, 14)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 14, $this->source); })()), "update", [], "any", false, false, false, 14), "errors", [], "any", false, false, false, 14))); })) ||  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), ((        // line 17
array_key_exists("analyzeSummary", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["analyzeSummary"]) || array_key_exists("analyzeSummary", $context) ? $context["analyzeSummary"] : (function () { throw new RuntimeError('Variable "analyzeSummary" does not exist.', 17, $this->source); })()), [])) : ([])), function ($__group__) use ($context, $macros) { $context["group"] = $__group__; return ((CoreExtension::getAttribute($this->env, $this->source,         // line 18
($context["group"] ?? null), "errors", [], "any", true, true, false, 18) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["group"] ?? null), "errors", [], "any", false, true, false, 18), "messages", [], "any", true, true, false, 18)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 18, $this->source); })()), "errors", [], "any", false, false, false, 18), "messages", [], "any", false, false, false, 18))); })));
        // line 21
        yield "    ";
        $context["id"] = (((($tmp = (isset($context["hasErrors"]) || array_key_exists("hasErrors", $context) ? $context["hasErrors"] : (function () { throw new RuntimeError('Variable "hasErrors" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("campaignImportError") : ("campaignImportSuccess"));
        // line 22
        yield "
    <div class=\"row ma-lg\" id=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 23, $this->source); })()), "html", null, true);
        yield "\">
        <div class=\"col-sm-offset-3 col-sm-6 text-center\">
            <div class=\"panel panel-";
        // line 25
        if ((($tmp = (isset($context["hasErrors"]) || array_key_exists("hasErrors", $context) ? $context["hasErrors"] : (function () { throw new RuntimeError('Variable "hasErrors" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "danger";
        } elseif ((($tmp = (isset($context["isComplete"]) || array_key_exists("isComplete", $context) ? $context["isComplete"] : (function () { throw new RuntimeError('Variable "isComplete" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "success";
        } else {
            yield "info";
        }
        yield "\">
                <div class=\"panel-heading text-center\">
                    <h4 class=\"panel-title\">
                        ";
        // line 28
        yield (((($tmp = (isset($context["hasErrors"]) || array_key_exists("hasErrors", $context) ? $context["hasErrors"] : (function () { throw new RuntimeError('Variable "hasErrors" does not exist.', 28, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.error"), "html", null, true)) : ((((($tmp =         // line 30
(isset($context["isComplete"]) || array_key_exists("isComplete", $context) ? $context["isComplete"] : (function () { throw new RuntimeError('Variable "isComplete" does not exist.', 30, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.success"), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.inprogress"), "html", null, true)))));
        // line 33
        yield "
                    </h4>
                </div>
                <div class=\"panel-body\">

                    ";
        // line 38
        if ((($tmp = (isset($context["hasErrors"]) || array_key_exists("hasErrors", $context) ? $context["hasErrors"] : (function () { throw new RuntimeError('Variable "hasErrors" does not exist.', 38, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "                        ";
            yield from $this->load("@MauticCampaign/Import/_import_error_block.html.twig", 39)->unwrap()->yield($context);
            // line 40
            yield "
                    ";
        } elseif ((($tmp =  !        // line 41
(isset($context["isComplete"]) || array_key_exists("isComplete", $context) ? $context["isComplete"] : (function () { throw new RuntimeError('Variable "isComplete" does not exist.', 41, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "                        <form method=\"post\" action=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_import_action", ["objectAction" => "progress"]);
            yield "\">
                            ";
            // line 43
            $context["processedUuids"] = [];
            // line 44
            yield "                            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["analyzeSummary"]) || array_key_exists("analyzeSummary", $context) ? $context["analyzeSummary"] : (function () { throw new RuntimeError('Variable "analyzeSummary" does not exist.', 44, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 45
                yield "                                ";
                $context["merged"] = [];
                // line 46
                yield "                                ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", true, true, false, 46)) {
                    // line 47
                    yield "                                    ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", false, false, false, 47));
                    foreach ($context['_seq'] as $context["entity"] => $context["details"]) {
                        // line 48
                        yield "                                        ";
                        $context["skip"] = false;
                        // line 49
                        yield "                                        ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 49));
                        foreach ($context['_seq'] as $context["_key"] => $context["uuid"]) {
                            // line 50
                            yield "                                            ";
                            if (CoreExtension::inFilter($context["uuid"], (isset($context["processedUuids"]) || array_key_exists("processedUuids", $context) ? $context["processedUuids"] : (function () { throw new RuntimeError('Variable "processedUuids" does not exist.', 50, $this->source); })()))) {
                                // line 51
                                yield "                                                ";
                                $context["skip"] = true;
                                // line 52
                                yield "                                            ";
                            }
                            // line 53
                            yield "                                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['uuid'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 54
                        yield "
                                        ";
                        // line 55
                        if ((($tmp =  !(isset($context["skip"]) || array_key_exists("skip", $context) ? $context["skip"] : (function () { throw new RuntimeError('Variable "skip" does not exist.', 55, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 56
                            yield "                                            ";
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 56));
                            foreach ($context['_seq'] as $context["_key"] => $context["uuid"]) {
                                // line 57
                                yield "                                                ";
                                $context["processedUuids"] = Twig\Extension\CoreExtension::merge((isset($context["processedUuids"]) || array_key_exists("processedUuids", $context) ? $context["processedUuids"] : (function () { throw new RuntimeError('Variable "processedUuids" does not exist.', 57, $this->source); })()), [$context["uuid"]]);
                                // line 58
                                yield "                                            ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['uuid'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 59
                            yield "                                            ";
                            $context["merged"] = Twig\Extension\CoreExtension::merge((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 59, $this->source); })()), [($context["entity"] . "_update") => Twig\Extension\CoreExtension::merge($context["details"], ["status" => "Update"])]);
                            // line 60
                            yield "                                        ";
                        }
                        // line 61
                        yield "                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['entity'], $context['details'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 62
                    yield "                                ";
                }
                // line 63
                yield "                                ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["group"], "new", [], "any", true, true, false, 63)) {
                    // line 64
                    yield "                                    ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "new", [], "any", false, false, false, 64));
                    foreach ($context['_seq'] as $context["entity"] => $context["details"]) {
                        // line 65
                        yield "                                        ";
                        $context["skip"] = false;
                        // line 66
                        yield "                                        ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 66));
                        foreach ($context['_seq'] as $context["_key"] => $context["uuid"]) {
                            // line 67
                            yield "                                            ";
                            if (CoreExtension::inFilter($context["uuid"], (isset($context["processedUuids"]) || array_key_exists("processedUuids", $context) ? $context["processedUuids"] : (function () { throw new RuntimeError('Variable "processedUuids" does not exist.', 67, $this->source); })()))) {
                                // line 68
                                yield "                                                ";
                                $context["skip"] = true;
                                // line 69
                                yield "                                            ";
                            }
                            // line 70
                            yield "                                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['uuid'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 71
                        yield "
                                        ";
                        // line 72
                        if ((($tmp =  !(isset($context["skip"]) || array_key_exists("skip", $context) ? $context["skip"] : (function () { throw new RuntimeError('Variable "skip" does not exist.', 72, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 73
                            yield "                                            ";
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["details"], "uuids", [], "any", false, false, false, 73));
                            foreach ($context['_seq'] as $context["_key"] => $context["uuid"]) {
                                // line 74
                                yield "                                                ";
                                $context["processedUuids"] = Twig\Extension\CoreExtension::merge((isset($context["processedUuids"]) || array_key_exists("processedUuids", $context) ? $context["processedUuids"] : (function () { throw new RuntimeError('Variable "processedUuids" does not exist.', 74, $this->source); })()), [$context["uuid"]]);
                                // line 75
                                yield "                                            ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['uuid'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 76
                            yield "                                            ";
                            $context["merged"] = Twig\Extension\CoreExtension::merge((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 76, $this->source); })()), [($context["entity"] . "_create") => Twig\Extension\CoreExtension::merge($context["details"], ["status" => "Create"])]);
                            // line 77
                            yield "                                        ";
                        }
                        // line 78
                        yield "                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['entity'], $context['details'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 79
                    yield "                                ";
                }
                // line 80
                yield "                                ";
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 80, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 81
                    yield "                                    ";
                    yield from $this->load("@MauticCampaign/Import/_summary_table.html.twig", 81)->unwrap()->yield(CoreExtension::merge($context, ["summary" =>                     // line 82
(isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 82, $this->source); })()), "tableId" => "importCombinedTable", "isAnalyzeStage" => true]));
                    // line 86
                    yield "                                ";
                }
                // line 87
                yield "                            ";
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
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 88
            yield "
                            <div class=\"justify-content-center gap-3 mt-md\">
                                ";
            // line 90
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/confirm.html.twig", ["btnClass" => "btn btn-danger btn-nospin", "message" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancelmessage"), "confirmText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancelconfirm"), "confirmAction" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_campaign_import_action", ["objectAction" => "cancel"]), "iconClass" => "ri-delete-bin-line", "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.cancel")]);
            // line 97
            yield "

                                <button type=\"submit\" class=\"btn btn-primary\">
                                    <i class=\"ri-play-line me-1\"></i>
                                    ";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.proceed"), "html", null, true);
            yield "
                                </button>
                            </div>
                        </form>

                    ";
        } else {
            // line 107
            yield "                        <h4 class=\"text-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.finished"), "html", null, true);
            yield "</h4>

                        ";
            // line 109
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["importSummary"]) || array_key_exists("importSummary", $context) ? $context["importSummary"] : (function () { throw new RuntimeError('Variable "importSummary" does not exist.', 109, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 110
                yield "                            ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", true, true, false, 110) && CoreExtension::inFilter("email", Twig\Extension\CoreExtension::keys(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", false, false, false, 110))))) {
                    // line 111
                    yield "                                ";
                    $context["emailName"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", false, false, false, 111), "email", [], "array", false, false, false, 111), "names", [], "any", false, false, false, 111), 0, [], "array", false, false, false, 111);
                    // line 112
                    yield "                                <h4 class=\"text-info pa-sm\">
                                    ";
                    // line 113
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.email_notice", ["%emailName%" => (isset($context["emailName"]) || array_key_exists("emailName", $context) ? $context["emailName"] : (function () { throw new RuntimeError('Variable "emailName" does not exist.', 113, $this->source); })())]), "html", null, true);
                    yield "
                                </h4>
                            ";
                }
                // line 116
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 117
            yield "
                        ";
            // line 118
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["importSummary"]) || array_key_exists("importSummary", $context) ? $context["importSummary"] : (function () { throw new RuntimeError('Variable "importSummary" does not exist.', 118, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 119
                yield "                            ";
                $context["merged"] = [];
                // line 120
                yield "                            ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", true, true, false, 120)) {
                    // line 121
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "update", [], "any", false, false, false, 121));
                    foreach ($context['_seq'] as $context["entity"] => $context["details"]) {
                        // line 122
                        yield "                                    ";
                        $context["merged"] = Twig\Extension\CoreExtension::merge((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 122, $this->source); })()), [($context["entity"] . "_update") => Twig\Extension\CoreExtension::merge($context["details"], ["status" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.status.updated")])]);
                        // line 123
                        yield "                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['entity'], $context['details'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 124
                    yield "                            ";
                }
                // line 125
                yield "                            ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["group"], "new", [], "any", true, true, false, 125)) {
                    // line 126
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "new", [], "any", false, false, false, 126));
                    foreach ($context['_seq'] as $context["entity"] => $context["details"]) {
                        // line 127
                        yield "                                    ";
                        $context["merged"] = Twig\Extension\CoreExtension::merge((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 127, $this->source); })()), [($context["entity"] . "_create") => Twig\Extension\CoreExtension::merge($context["details"], ["status" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.campaign.campaign.import.status.created")])]);
                        // line 128
                        yield "                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['entity'], $context['details'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 129
                    yield "                            ";
                }
                // line 130
                yield "                            ";
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 130, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 131
                    yield "                                ";
                    yield from $this->load("@MauticCampaign/Import/_summary_table.html.twig", 131)->unwrap()->yield(CoreExtension::merge($context, ["summary" =>                     // line 132
(isset($context["merged"]) || array_key_exists("merged", $context) ? $context["merged"] : (function () { throw new RuntimeError('Variable "merged" does not exist.', 132, $this->source); })()), "tableId" => "importCombinedTable", "showLinks" => true]));
                    // line 136
                    yield "                            ";
                }
                // line 137
                yield "                        ";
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
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 138
            yield "

                        ";
            // line 140
            yield from $this->load("@MauticCampaign/Import/_import_buttons.html.twig", 140)->unwrap()->yield($context);
            // line 141
            yield "                    ";
        }
        // line 142
        yield "                </div>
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
        return "@MauticCampaign/Import/progress.html.twig";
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
        return array (  472 => 142,  469 => 141,  467 => 140,  463 => 138,  449 => 137,  446 => 136,  444 => 132,  442 => 131,  439 => 130,  436 => 129,  430 => 128,  427 => 127,  422 => 126,  419 => 125,  416 => 124,  410 => 123,  407 => 122,  402 => 121,  399 => 120,  396 => 119,  379 => 118,  376 => 117,  370 => 116,  364 => 113,  361 => 112,  358 => 111,  355 => 110,  351 => 109,  345 => 107,  336 => 101,  330 => 97,  328 => 90,  324 => 88,  310 => 87,  307 => 86,  305 => 82,  303 => 81,  300 => 80,  297 => 79,  291 => 78,  288 => 77,  285 => 76,  279 => 75,  276 => 74,  271 => 73,  269 => 72,  266 => 71,  260 => 70,  257 => 69,  254 => 68,  251 => 67,  246 => 66,  243 => 65,  238 => 64,  235 => 63,  232 => 62,  226 => 61,  223 => 60,  220 => 59,  214 => 58,  211 => 57,  206 => 56,  204 => 55,  201 => 54,  195 => 53,  192 => 52,  189 => 51,  186 => 50,  181 => 49,  178 => 48,  173 => 47,  170 => 46,  167 => 45,  149 => 44,  147 => 43,  142 => 42,  140 => 41,  137 => 40,  134 => 39,  132 => 38,  125 => 33,  123 => 30,  122 => 28,  110 => 25,  105 => 23,  102 => 22,  99 => 21,  97 => 18,  96 => 17,  95 => 14,  94 => 13,  92 => 12,  89 => 11,  86 => 10,  79 => 9,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCampaign/Import/progress.html.twig", "/var/www/html/mautic/app/bundles/CampaignBundle/Resources/views/Import/progress.html.twig");
    }
}
