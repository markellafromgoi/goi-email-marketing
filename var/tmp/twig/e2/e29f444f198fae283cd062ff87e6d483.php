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

/* @MauticCore/Components/card.html.twig */
class __TwigTemplate_7b4ded10120d9c02ceeb0997effab457 extends Template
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
        $context["ctaIcons"] = ["local" => "ri-arrow-right-line", "jump" => "ri-arrow-down-line", "external" => "ri-external-link-line", "new tab" => "ri-window-2-line", "download" => "ri-download-line", "video" => "ri-play-fill", "pdf" => "ri-file-pdf-2-line", "blog" => "ri-article-line", "modal" => "ri-rectangle-line", "email" => "ri-mail-line", "schedule" => "ri-calendar-line", "chat" => "ri-chat-1-line", "call" => "ri-phone-line"];
        // line 16
        yield "
";
        // line 17
        $context["type"] = ((array_key_exists("type", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 17, $this->source); })()), "default")) : ("default"));
        // line 18
        $context["aspectRatio"] = ((array_key_exists("aspectRatio", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["aspectRatio"]) || array_key_exists("aspectRatio", $context) ? $context["aspectRatio"] : (function () { throw new RuntimeError('Variable "aspectRatio" does not exist.', 18, $this->source); })()), ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 18, $this->source); })()) == "link")) ? ("2:1") : ("4:3")))) : (((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 18, $this->source); })()) == "link")) ? ("2:1") : ("4:3"))));
        // line 19
        $context["ctaType"] = ((array_key_exists("ctaType", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["ctaType"]) || array_key_exists("ctaType", $context) ? $context["ctaType"] : (function () { throw new RuntimeError('Variable "ctaType" does not exist.', 19, $this->source); })()), "local")) : ("local"));
        // line 20
        yield "
";
        // line 21
        $context["common_image_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 22
            yield "    ";
            if (array_key_exists("image", $context)) {
                // line 23
                yield "        <div class=\"card__image-wrapper d-flex\">
            <img class=\"image__img ";
                // line 24
                if ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 24, $this->source); })()) == "static") || ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 24, $this->source); })()) == "default"))) {
                    yield "as-4-3";
                }
                yield "\" src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 24, $this->source); })()), "src", [], "any", false, false, false, 24)), "html", null, true);
                yield "\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 24, $this->source); })()), "alt", [], "any", false, false, false, 24)), "html", null, true);
                yield "\">
        </div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 28
        yield "
";
        // line 29
        $context["common_eyebrow_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 30
            yield "    ";
            if (array_key_exists("eyebrow", $context)) {
                // line 31
                yield "        <div class=\"card__eyebrow-wrapper type-label-02 text-secondary mb-8\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["eyebrow"]) || array_key_exists("eyebrow", $context) ? $context["eyebrow"] : (function () { throw new RuntimeError('Variable "eyebrow" does not exist.', 31, $this->source); })())), "html", null, true);
                yield "</div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 34
        yield "
";
        // line 35
        $context["common_heading_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 36
            yield "    ";
            if (array_key_exists("heading", $context)) {
                // line 37
                yield "        <div class=\"card__heading-wrapper\">
            <h3 class=\"card-heading ";
                // line 38
                if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()) == "feature--large")) {
                    yield "type-fluid-heading-04";
                } else {
                    yield "type-heading-0";
                    yield ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()) == "link")) ? ("2") : ("3"));
                }
                yield " ";
                if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()) == "feature--large")) {
                    yield "mb-32";
                } elseif ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()) != "pictogram") && ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()) != "link"))) {
                    yield "mb-64";
                }
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 38, $this->source); })())), "html", null, true);
                yield "</h3>
        </div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 42
        yield "
";
        // line 43
        $context["common_copy_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 44
            yield "    ";
            if (array_key_exists("copy", $context)) {
                // line 45
                yield "        <div class=\"card__copy type-body-02 pr-32 mb-32 ";
                if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 45, $this->source); })()) == "pictogram")) {
                    yield "mt-32";
                }
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 45, $this->source); })())), "html", null, true);
                yield "</div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 48
        yield "
";
        // line 49
        $context["common_tags_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 50
            yield "    ";
            if (array_key_exists("tags", $context)) {
                // line 51
                yield "        <div class=\"mt-16\">
            ";
                // line 52
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 52)->unwrap()->yield(CoreExtension::merge($context, ["tags" => (isset($context["tags"]) || array_key_exists("tags", $context) ? $context["tags"] : (function () { throw new RuntimeError('Variable "tags" does not exist.', 52, $this->source); })())]));
                // line 53
                yield "        </div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 56
        yield "
";
        // line 57
        $context["common_pictogram_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 58
            yield "    ";
            if ((((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 58, $this->source); })()) == "pictogram") && array_key_exists("pictogram", $context))) {
                // line 59
                yield "        <div class=\"card__pictogram-wrapper mt-a\">
            ";
                // line 60
                yield from $this->load("@MauticCore/Components/pictogram.html.twig", 60)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => (isset($context["pictogram"]) || array_key_exists("pictogram", $context) ? $context["pictogram"] : (function () { throw new RuntimeError('Variable "pictogram" does not exist.', 60, $this->source); })()), "size" => 48]));
                // line 61
                yield "        </div>
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 64
        yield "
    ";
        // line 66
        yield "    ";
        if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 66, $this->source); })()) == "static")) {
            // line 67
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 68
                yield "            ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 68, $this->source); })()), "html", null, true);
                yield "
            <div class=\"card__wrapper\" aspect-ratio=\"";
                // line 69
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["aspectRatio"]) || array_key_exists("aspectRatio", $context) ? $context["aspectRatio"] : (function () { throw new RuntimeError('Variable "aspectRatio" does not exist.', 69, $this->source); })()), "html", null, true);
                yield "\">
                <div class=\"card__content\">
                    ";
                // line 71
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_eyebrow_content"]) || array_key_exists("common_eyebrow_content", $context) ? $context["common_eyebrow_content"] : (function () { throw new RuntimeError('Variable "common_eyebrow_content" does not exist.', 71, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 72
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 72, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 73, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 74
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_tags_content"]) || array_key_exists("common_tags_content", $context) ? $context["common_tags_content"] : (function () { throw new RuntimeError('Variable "common_tags_content" does not exist.', 74, $this->source); })()), "html", null, true);
                yield "
                    <div class=\"card__footer-wrapper\">
                        ";
                // line 76
                if (array_key_exists("cta", $context)) {
                    // line 77
                    yield "                            ";
                    yield from $this->load("@MauticCore/Helper/button.html.twig", 77)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [Twig\Extension\CoreExtension::merge((isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 77, $this->source); })()), ["variant" => "link", "icon" => "ri-arrow-right-line", "attributes" => ["class" => "type-body-02"]])]]));
                    // line 78
                    yield "                        ";
                }
                // line 79
                yield "                    </div>
                </div>
            </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 83
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 83)->unwrap()->yield(CoreExtension::merge($context, ["type" => "base", "content" =>             // line 85
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 85, $this->source); })()), "className" => ("card pa-0" . ((            // line 86
array_key_exists("disabled", $context)) ? (" tile--disabled") : ("")))]));
            // line 88
            yield "
    ";
            // line 90
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 90, $this->source); })()) == "logo")) {
            // line 91
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 92
                yield "            ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 92, $this->source); })()), "html", null, true);
                yield "
            <div class=\"card__wrapper\">
                <div class=\"card__content\">
                    ";
                // line 95
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_eyebrow_content"]) || array_key_exists("common_eyebrow_content", $context) ? $context["common_eyebrow_content"] : (function () { throw new RuntimeError('Variable "common_eyebrow_content" does not exist.', 95, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 96, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 97
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 97, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 98
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_tags_content"]) || array_key_exists("common_tags_content", $context) ? $context["common_tags_content"] : (function () { throw new RuntimeError('Variable "common_tags_content" does not exist.', 98, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 102
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 102)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 104
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 104, $this->source); })()), "className" => ("card pa-0 card--link" . ((            // line 105
array_key_exists("disabled", $context)) ? (" tile--disabled") : (""))), "icon" => CoreExtension::getAttribute($this->env, $this->source,             // line 106
(isset($context["ctaIcons"]) || array_key_exists("ctaIcons", $context) ? $context["ctaIcons"] : (function () { throw new RuntimeError('Variable "ctaIcons" does not exist.', 106, $this->source); })()), (isset($context["ctaType"]) || array_key_exists("ctaType", $context) ? $context["ctaType"] : (function () { throw new RuntimeError('Variable "ctaType" does not exist.', 106, $this->source); })()), [], "array", false, false, false, 106), "href" =>             // line 107
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 107, $this->source); })())]));
            // line 109
            yield "
    ";
            // line 111
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 111, $this->source); })()) == "link")) {
            // line 112
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 113
                yield "            <div class=\"card__wrapper\" aspect-ratio=\"2:1\">
                <div class=\"card__content\">
                    ";
                // line 115
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 115, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 116
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 116, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
            
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 121
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 121)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 123
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 123, $this->source); })()), "className" => ("card pa-0 card--link" . ((            // line 124
array_key_exists("disabled", $context)) ? (" tile--disabled") : (""))), "icon" => CoreExtension::getAttribute($this->env, $this->source,             // line 125
(isset($context["ctaIcons"]) || array_key_exists("ctaIcons", $context) ? $context["ctaIcons"] : (function () { throw new RuntimeError('Variable "ctaIcons" does not exist.', 125, $this->source); })()), (isset($context["ctaType"]) || array_key_exists("ctaType", $context) ? $context["ctaType"] : (function () { throw new RuntimeError('Variable "ctaType" does not exist.', 125, $this->source); })()), [], "array", false, false, false, 125), "href" =>             // line 126
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 126, $this->source); })())]));
            // line 128
            yield "
    ";
            // line 130
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 130, $this->source); })()) == "pictogram")) {
            // line 131
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 132
                yield "            <div class=\"card__wrapper d-flex fd-column\">
                <div class=\"card__content d-flex fd-column fg-1 pb-64\">
                    ";
                // line 134
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 134, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 135
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 135, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_pictogram_content"]) || array_key_exists("common_pictogram_content", $context) ? $context["common_pictogram_content"] : (function () { throw new RuntimeError('Variable "common_pictogram_content" does not exist.', 136, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 140
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 140)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 142
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 142, $this->source); })()), "className" => ("card pa-0 card--link" . ((            // line 143
array_key_exists("disabled", $context)) ? (" tile--disabled") : (""))), "icon" => CoreExtension::getAttribute($this->env, $this->source,             // line 144
(isset($context["ctaIcons"]) || array_key_exists("ctaIcons", $context) ? $context["ctaIcons"] : (function () { throw new RuntimeError('Variable "ctaIcons" does not exist.', 144, $this->source); })()), (isset($context["ctaType"]) || array_key_exists("ctaType", $context) ? $context["ctaType"] : (function () { throw new RuntimeError('Variable "ctaType" does not exist.', 144, $this->source); })()), [], "array", false, false, false, 144), "href" =>             // line 145
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 145, $this->source); })())]));
            // line 147
            yield "
    ";
            // line 149
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 149, $this->source); })()) == "default")) {
            // line 150
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 151
                yield "            ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 151, $this->source); })()), "html", null, true);
                yield "
            <div class=\"card__wrapper ";
                // line 152
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["aspectRatio"]) || array_key_exists("aspectRatio", $context) ? $context["aspectRatio"] : (function () { throw new RuntimeError('Variable "aspectRatio" does not exist.', 152, $this->source); })()), "html", null, true);
                yield "\">
                <div class=\"card__content\">
                    ";
                // line 154
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_eyebrow_content"]) || array_key_exists("common_eyebrow_content", $context) ? $context["common_eyebrow_content"] : (function () { throw new RuntimeError('Variable "common_eyebrow_content" does not exist.', 154, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 155
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 155, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 156, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 157
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_tags_content"]) || array_key_exists("common_tags_content", $context) ? $context["common_tags_content"] : (function () { throw new RuntimeError('Variable "common_tags_content" does not exist.', 157, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 161
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 161)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 163
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 163, $this->source); })()), "className" => ("card pa-0 card--link" . ((            // line 164
array_key_exists("disabled", $context)) ? (" tile--disabled") : (""))), "href" =>             // line 165
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 165, $this->source); })())]));
            // line 167
            yield "
    ";
            // line 169
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 169, $this->source); })()) == "feature")) {
            // line 170
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 171
                yield "        <div class=\"d-flex fd-column fd-row-md\">
            <div class=\"d-flex fg-1 fs-1 fb-0 as-1-1\">
                ";
                // line 173
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 173, $this->source); })()), "html", null, true);
                yield "
            </div>
            <div class=\"fg-1 fs-1 fb-0\">
            <div class=\"card__wrapper as-1-1\">
                <div class=\"card__content\">
                    ";
                // line 178
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 178, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
            </div>
        </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 184
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 184)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 186
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 186, $this->source); })()), "className" => "card pa-0 card--link", "href" =>             // line 188
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 188, $this->source); })())]));
            // line 190
            yield "
        ";
            // line 192
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 192, $this->source); })()) == "feature--large")) {
            // line 193
            yield "        ";
            $context["cardContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 194
                yield "        <div class=\"d-flex fd-column fd-row-lg\">
            <div class=\"d-flex fg-1 fs-1 fb-0 as-1-1\">
                ";
                // line 196
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 196, $this->source); })()), "html", null, true);
                yield "
            </div>
            <div class=\"fg-1 fs-1 fb-0\">
            <div class=\"card__wrapper as-1-1\">
                <div class=\"card__content pa-32\">
                    ";
                // line 201
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_eyebrow_content"]) || array_key_exists("common_eyebrow_content", $context) ? $context["common_eyebrow_content"] : (function () { throw new RuntimeError('Variable "common_eyebrow_content" does not exist.', 201, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 202
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_heading_content"]) || array_key_exists("common_heading_content", $context) ? $context["common_heading_content"] : (function () { throw new RuntimeError('Variable "common_heading_content" does not exist.', 202, $this->source); })()), "html", null, true);
                yield "
                    ";
                // line 203
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_copy_content"]) || array_key_exists("common_copy_content", $context) ? $context["common_copy_content"] : (function () { throw new RuntimeError('Variable "common_copy_content" does not exist.', 203, $this->source); })()), "html", null, true);
                yield "
                </div>
            </div>
            </div>
        </div>
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 209
            yield "        ";
            yield from $this->load("@MauticCore/Components/tile.html.twig", 209)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>             // line 211
(isset($context["cardContent"]) || array_key_exists("cardContent", $context) ? $context["cardContent"] : (function () { throw new RuntimeError('Variable "cardContent" does not exist.', 211, $this->source); })()), "className" => "card pa-0 card--link", "href" =>             // line 213
(isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 213, $this->source); })()), "icon" => CoreExtension::getAttribute($this->env, $this->source,             // line 214
(isset($context["ctaIcons"]) || array_key_exists("ctaIcons", $context) ? $context["ctaIcons"] : (function () { throw new RuntimeError('Variable "ctaIcons" does not exist.', 214, $this->source); })()), (isset($context["ctaType"]) || array_key_exists("ctaType", $context) ? $context["ctaType"] : (function () { throw new RuntimeError('Variable "ctaType" does not exist.', 214, $this->source); })()), [], "array", false, false, false, 214)]));
            // line 216
            yield "    ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/card.html.twig";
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
        return array (  478 => 216,  476 => 214,  475 => 213,  474 => 211,  472 => 209,  462 => 203,  458 => 202,  454 => 201,  446 => 196,  442 => 194,  439 => 193,  436 => 192,  433 => 190,  431 => 188,  430 => 186,  428 => 184,  418 => 178,  410 => 173,  406 => 171,  403 => 170,  400 => 169,  397 => 167,  395 => 165,  394 => 164,  393 => 163,  391 => 161,  383 => 157,  379 => 156,  375 => 155,  371 => 154,  366 => 152,  361 => 151,  358 => 150,  355 => 149,  352 => 147,  350 => 145,  349 => 144,  348 => 143,  347 => 142,  345 => 140,  337 => 136,  333 => 135,  329 => 134,  325 => 132,  322 => 131,  319 => 130,  316 => 128,  314 => 126,  313 => 125,  312 => 124,  311 => 123,  309 => 121,  300 => 116,  296 => 115,  292 => 113,  289 => 112,  286 => 111,  283 => 109,  281 => 107,  280 => 106,  279 => 105,  278 => 104,  276 => 102,  268 => 98,  264 => 97,  260 => 96,  256 => 95,  249 => 92,  246 => 91,  243 => 90,  240 => 88,  238 => 86,  237 => 85,  235 => 83,  228 => 79,  225 => 78,  222 => 77,  220 => 76,  215 => 74,  211 => 73,  207 => 72,  203 => 71,  198 => 69,  193 => 68,  190 => 67,  187 => 66,  184 => 64,  178 => 61,  176 => 60,  173 => 59,  170 => 58,  168 => 57,  165 => 56,  159 => 53,  157 => 52,  154 => 51,  151 => 50,  149 => 49,  146 => 48,  134 => 45,  131 => 44,  129 => 43,  126 => 42,  105 => 38,  102 => 37,  99 => 36,  97 => 35,  94 => 34,  86 => 31,  83 => 30,  81 => 29,  78 => 28,  64 => 24,  61 => 23,  58 => 22,  56 => 21,  53 => 20,  51 => 19,  49 => 18,  47 => 17,  44 => 16,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/card.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/card.html.twig");
    }
}
