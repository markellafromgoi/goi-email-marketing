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

/* @MauticAsset/Modules/preview.html.twig */
class __TwigTemplate_5a95b578babde3eca73e310170ac6435 extends Template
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
        $context["variant"] = ((array_key_exists("variant", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 1, $this->source); })()), "")) : (""));
        // line 2
        $context["isPreviewable"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 2, $this->source); })()), "isImage", [], "method", false, false, false, 2) || ("pdf" == Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 2, $this->source); })()), "getFileType", [], "method", false, false, false, 2)))) || (is_string($_v0 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 2, $this->source); })()), "getMime", [], "method", false, false, false, 2)) && is_string($_v1 = "video") && str_starts_with($_v0, $_v1))) || (is_string($_v2 = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 2, $this->source); })()), "getMime", [], "method", false, false, false, 2)) && is_string($_v3 = "audio") && str_starts_with($_v2, $_v3)));
        // line 3
        yield "
";
        // line 25
        yield "
";
        // line 26
        if (((isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 26, $this->source); })()) == "interactive")) {
            // line 27
            yield "    ";
            if ((($tmp = (isset($context["isPreviewable"]) || array_key_exists("isPreviewable", $context) ? $context["isPreviewable"] : (function () { throw new RuntimeError('Variable "isPreviewable" does not exist.', 27, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 28
                yield "    <h5 class=\"fw-sb mb-xs\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.asset.preview"), "html", null, true);
                yield "</h5>

    <div class=\"asset-preview\">
        ";
                // line 31
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 31, $this->source); })()), "isImage", [], "method", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 32
                    yield "        <div class=\"asset-preview--image\">
            <div class=\"asset-preview__label\">
                ";
                    // line 34
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 34)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.asset.click_to_zoom", "color" => "gray", "size" => "sm"]]]));
                    // line 43
                    yield "            </div>
            ";
                    // line 44
                    yield $this->getTemplateForMacro("macro_renderPreviewContent", $context, 44, $this->getSourceContext())->macro_renderPreviewContent(...[(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 44, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 44, $this->source); })())]);
                    yield "
        </div>
        ";
                } elseif (("pdf" == Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,                 // line 46
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 46, $this->source); })()), "getFileType", [], "method", false, false, false, 46)))) {
                    // line 47
                    yield "            <div class=\"asset-preview__label\">
                ";
                    // line 48
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 48)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.asset.click_to_view_full_size", "color" => "gray", "size" => "sm", "attributes" => ["href" => "#", "data-toggle" => "modal", "data-target" => "#pdf-preview-modal"]]]]));
                    // line 62
                    yield "            </div>
            <div class=\"pdf-preview-thumbnail\">
                ";
                    // line 64
                    yield $this->getTemplateForMacro("macro_renderPreviewContent", $context, 64, $this->getSourceContext())->macro_renderPreviewContent(...[(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 64, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 64, $this->source); })())]);
                    yield "
            </div>
            
            ";
                    // line 67
                    yield from $this->load("@MauticCore/Components/modal.html.twig", 67)->unwrap()->yield(CoreExtension::merge($context, ["id" => "pdf-preview-modal", "size" => "xl", "type" => "productive", "modalHeading" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,                     // line 71
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 71, $this->source); })()), "getTitle", [], "method", false, false, false, 71)), "modalAriaLabel" => "PDF Preview", "modalContent" => $this->getTemplateForMacro("macro_renderPreviewContent", $context, 73, $this->getSourceContext())->macro_renderPreviewContent(...[                    // line 73
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 73, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 73, $this->source); })())]), "hasScrollingContent" => false]));
                    // line 76
                    yield "        ";
                } else {
                    // line 77
                    yield "            ";
                    yield $this->getTemplateForMacro("macro_renderPreviewContent", $context, 77, $this->getSourceContext())->macro_renderPreviewContent(...[(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 77, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 77, $this->source); })())]);
                    yield "
        ";
                }
                // line 79
                yield "    </div>
    ";
            } else {
                // line 81
                yield "    <div class=\"d-flex jc-center ai-center text-helper\">
        <i class=\"";
                // line 82
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 82, $this->source); })()), "getIconClass", [], "method", false, false, false, 82), "html", null, true);
                yield " ri-lg mr-xs\"></i>
        <span>";
                // line 83
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.no_preview"), "html", null, true);
                yield "</span>
    </div>
    ";
            }
            // line 86
            yield "    <div class=\"clearfix\"></div>

";
        } elseif ((        // line 88
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 88, $this->source); })()) == "dialog")) {
            // line 89
            yield "    ";
            $context["modalId"] = ("asset-dialog-preview-modal-" . ((CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "id", [], "any", true, true, false, 89)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 89, $this->source); })()), "id", [], "any", false, false, false, 89), "new")) : ("new")));
            // line 90
            yield "    ";
            if ((($tmp = (isset($context["isPreviewable"]) || array_key_exists("isPreviewable", $context) ? $context["isPreviewable"] : (function () { throw new RuntimeError('Variable "isPreviewable" does not exist.', 90, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 91
                yield "        ";
                yield from $this->load("@MauticCore/Components/tile.html.twig", 91)->unwrap()->yield(CoreExtension::merge($context, ["type" => "mini", "href" => "#", "title" => "mautic.asset.open_preview", "icon" => "ri-rectangle-line", "attributes" => ["data-toggle" => "modal", "data-target" => ("#" .                 // line 98
(isset($context["modalId"]) || array_key_exists("modalId", $context) ? $context["modalId"] : (function () { throw new RuntimeError('Variable "modalId" does not exist.', 98, $this->source); })()))]]));
                // line 101
                yield "    ";
            }
            // line 102
            yield "
    ";
            // line 103
            yield from $this->load("@MauticCore/Components/modal.html.twig", 103)->unwrap()->yield(CoreExtension::merge($context, ["id" =>             // line 104
(isset($context["modalId"]) || array_key_exists("modalId", $context) ? $context["modalId"] : (function () { throw new RuntimeError('Variable "modalId" does not exist.', 104, $this->source); })()), "size" => "xl", "type" => "productive", "modalHeading" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 107
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 107, $this->source); })()), "getTitle", [], "method", false, false, false, 107)), "modalAriaLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.preview.ariaLabel", ["%title%" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source,             // line 108
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 108, $this->source); })()), "getTitle", [], "method", false, false, false, 108))]), "modalContent" => $this->getTemplateForMacro("macro_renderPreviewContent", $context, 109, $this->getSourceContext())->macro_renderPreviewContent(...[            // line 109
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 109, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 109, $this->source); })())])]));
        } else {
            // line 112
            yield "    ";
            yield $this->getTemplateForMacro("macro_renderPreviewContent", $context, 112, $this->getSourceContext())->macro_renderPreviewContent(...[(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 112, $this->source); })()), (isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 112, $this->source); })())]);
            yield "
";
        }
        yield from [];
    }

    // line 4
    public function macro_renderPreviewContent($activeAsset = null, $assetDownloadUrl = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "activeAsset" => $activeAsset,
            "assetDownloadUrl" => $assetDownloadUrl,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 5
            yield "    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 5, $this->source); })()), "isImage", [], "method", false, false, false, 5)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 6
                yield "        <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 6, $this->source); })()) . "?stream=1"), "html", null, true);
                yield "\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 6, $this->source); })()), "getTitle", [], "method", false, false, false, 6));
                yield "\" class=\"img-thumbnail\" />
    ";
            } elseif (("pdf" == Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source,             // line 7
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 7, $this->source); })()), "getFileType", [], "method", false, false, false, 7)))) {
                // line 8
                yield "        <iframe src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 8, $this->source); })()) . "?stream=1#view=FitH"), "html", null, true);
                yield "\" style=\"width: 100%; height: 70vh; border: none;\" title=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.preview.pdf_iframe_title", ["%title%" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 8, $this->source); })()), "getTitle", [], "method", false, false, false, 8))]), "html", null, true);
                yield "\"></iframe>
    ";
            } elseif (((is_string($_v4 = CoreExtension::getAttribute($this->env, $this->source,             // line 9
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 9, $this->source); })()), "getMime", [], "method", false, false, false, 9)) && is_string($_v5 = "video") && str_starts_with($_v4, $_v5)) || CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 9, $this->source); })()), "getExtension", [], "method", false, false, false, 9), ["mpg", "mpeg", "mp4", "webm"]))) {
                // line 10
                yield "        <video src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 10, $this->source); })()) . "?stream=1"), "html", null, true);
                yield "\" controls style=\"width: 100%;\">
            ";
                // line 11
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.no_video_support"), "html", null, true);
                yield "
        </video>
    ";
            } elseif (((is_string($_v6 = CoreExtension::getAttribute($this->env, $this->source,             // line 13
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 13, $this->source); })()), "getMime", [], "method", false, false, false, 13)) && is_string($_v7 = "audio") && str_starts_with($_v6, $_v7)) || CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 13, $this->source); })()), "getExtension", [], "method", false, false, false, 13), ["mp3", "ogg", "wav"]))) {
                // line 14
                yield "        <audio controls>
            <source src=\"";
                // line 15
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 15, $this->source); })()) . "?stream=1"), "html", null, true);
                yield "\" type=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 15, $this->source); })()), "getMime", [], "method", false, false, false, 15), "html", null, true);
                yield "\">
            ";
                // line 16
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.no_audio_support"), "html", null, true);
                yield "
        </audio>
    ";
            } else {
                // line 19
                yield "        <div class=\"d-flex jc-center ai-center text-helper\">
            <i class=\"";
                // line 20
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 20, $this->source); })()), "getIconClass", [], "method", false, false, false, 20), "html", null, true);
                yield " ri-lg mr-xs\"></i>
            <span>";
                // line 21
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.no_preview"), "html", null, true);
                yield "</span>
        </div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticAsset/Modules/preview.html.twig";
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
        return array (  233 => 21,  229 => 20,  226 => 19,  220 => 16,  214 => 15,  211 => 14,  209 => 13,  204 => 11,  199 => 10,  197 => 9,  190 => 8,  188 => 7,  181 => 6,  178 => 5,  165 => 4,  156 => 112,  153 => 109,  152 => 108,  151 => 107,  150 => 104,  149 => 103,  146 => 102,  143 => 101,  141 => 98,  139 => 91,  136 => 90,  133 => 89,  131 => 88,  127 => 86,  121 => 83,  117 => 82,  114 => 81,  110 => 79,  104 => 77,  101 => 76,  99 => 73,  98 => 71,  97 => 67,  91 => 64,  87 => 62,  85 => 48,  82 => 47,  80 => 46,  75 => 44,  72 => 43,  70 => 34,  66 => 32,  64 => 31,  57 => 28,  54 => 27,  52 => 26,  49 => 25,  46 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticAsset/Modules/preview.html.twig", "/var/www/html/mautic/app/bundles/AssetBundle/Resources/views/Modules/preview.html.twig");
    }
}
