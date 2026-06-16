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

/* @MauticForm/Builder/_labels.html.twig */
class __TwigTemplate_50599a5c87771b529e2f24b4e5162514 extends Template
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
        $context["footerContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "    ";
            $context["typeIcons"] = ["button" => "ri-rectangle-fill", "captcha" => "ri-shield-check-line", "checkboxgrp" => "ri-checkbox-multiple-line", "freetext" => "ri-text", "freehtml" => "ri-code-line", "hidden" => "ri-eye-off-line", "lookup" => "ri-search-line", "password" => "ri-lock-password-line", "pagebreak" => "ri-separator", "radiogrp" => "ri-radio-button-line", "textarea" => "ri-text-wrap", "url" => "ri-link", "text" => "ri-input-field", "select" => "ri-list-check", "country" => "ri-map-pin-line", "number" => "ri-increase-decrease-line", "slider" => "ri-equalizer-line", "tel" => "ri-phone-line", "email" => "ri-mail-line", "date" => "ri-calendar-line", "datetime" => "ri-calendar-schedule-line", "companyLookup" => "ri-building-line", "file" => "ri-file-upload-line"];
            // line 27
            yield "
    ";
            // line 28
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "type", [], "any", true, true, false, 28)) {
                // line 29
                yield "    <!-- Field type -->
        ";
                // line 30
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 30)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => ("mautic.form.field.type." . CoreExtension::getAttribute($this->env, $this->source,                 // line 33
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 33, $this->source); })()), "type", [], "any", false, false, false, 33)), "icon" => (((CoreExtension::getAttribute($this->env, $this->source,                 // line 34
($context["typeIcons"] ?? null), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 34, $this->source); })()), "type", [], "any", false, false, false, 34), [], "array", true, true, false, 34) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["typeIcons"]) || array_key_exists("typeIcons", $context) ? $context["typeIcons"] : (function () { throw new RuntimeError('Variable "typeIcons" does not exist.', 34, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 34, $this->source); })()), "type", [], "any", false, false, false, 34), [], "array", false, false, false, 34)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["typeIcons"]) || array_key_exists("typeIcons", $context) ? $context["typeIcons"] : (function () { throw new RuntimeError('Variable "typeIcons" does not exist.', 34, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 34, $this->source); })()), "type", [], "any", false, false, false, 34), [], "array", false, false, false, 34)) : ("ri-input-field")), "color" => (((($tmp =                 // line 35
(isset($context["isConditional"]) || array_key_exists("isConditional", $context) ? $context["isConditional"] : (function () { throw new RuntimeError('Variable "isConditional" does not exist.', 35, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("warm-gray") : ("high-contrast")), "attributes" => ["data-toggle" => "tooltip", "data-original-title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.type")]]]]));
                // line 43
                yield "    ";
            }
            // line 44
            yield "
    ";
            // line 45
            if (((((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "mappedObject", [], "any", true, true, false, 45) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 45, $this->source); })()), "mappedObject", [], "any", false, false, false, 45))) && CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "mappedField", [], "any", true, true, false, 45)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 45, $this->source); })()), "mappedField", [], "any", false, false, false, 45))) && CoreExtension::getAttribute($this->env, $this->source, ($context["mappedFields"] ?? null), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 45, $this->source); })()), "mappedObject", [], "any", false, false, false, 45), [], "array", true, true, false, 45))) {
                // line 46
                yield "    <!-- Mapped field -->
    ";
                // line 47
                $context["fieldCollection"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mappedFields"]) || array_key_exists("mappedFields", $context) ? $context["mappedFields"] : (function () { throw new RuntimeError('Variable "mappedFields" does not exist.', 47, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 47, $this->source); })()), "mappedObject", [], "any", false, false, false, 47), [], "array", false, false, false, 47);
                // line 48
                yield "    ";
                $context["objectLabel"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 48, $this->source); })()), "mappedObject", [], "any", false, false, false, 48) == "company")) ? (Twig\Extension\CoreExtension::lower($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.company.company"))) : ((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 48, $this->source); })()), "mappedObject", [], "any", false, false, false, 48) == "contact")) ? (Twig\Extension\CoreExtension::lower($this->env->getCharset(), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.contact"))) : (Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 48, $this->source); })()), "mappedObject", [], "any", false, false, false, 48))))));
                // line 49
                yield "
    ";
                // line 50
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 50)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["color" => "green", "icon" => (((CoreExtension::getAttribute($this->env, $this->source,                 // line 53
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 53, $this->source); })()), "mappedObject", [], "any", false, false, false, 53) == "company")) ? ("ri-building-3-line") : ((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 53, $this->source); })()), "mappedObject", [], "any", false, false, false, 53) == "contact")) ? ("ri-contacts-book-line") : ("ri-shape-line")))), "label" => (((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source,                 // line 54
(isset($context["fieldCollection"]) || array_key_exists("fieldCollection", $context) ? $context["fieldCollection"] : (function () { throw new RuntimeError('Variable "fieldCollection" does not exist.', 54, $this->source); })()), "getFieldByKey", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 54, $this->source); })()), "mappedField", [], "any", false, false, false, 54), false], "method", false, false, false, 54))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["fieldCollection"]) || array_key_exists("fieldCollection", $context) ? $context["fieldCollection"] : (function () { throw new RuntimeError('Variable "fieldCollection" does not exist.', 54, $this->source); })()), "getFieldByKey", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 54, $this->source); })()), "mappedField", [], "any", false, false, false, 54)], "method", false, false, false, 54), "name", [], "any", false, false, false, 54)) : ((((CoreExtension::getAttribute($this->env, $this->source,                 // line 55
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 55, $this->source); })()), "mappedObject", [], "any", false, false, false, 55) == "contact")) ? (("mautic.lead.field." . CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 55, $this->source); })()), "mappedField", [], "any", false, false, false, 55))) : ((((CoreExtension::getAttribute($this->env, $this->source,                 // line 56
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 56, $this->source); })()), "mappedObject", [], "any", false, false, false, 56) == "company")) ? (("mautic.lead.field." . CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 56, $this->source); })()), "mappedField", [], "any", false, false, false, 56))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 56, $this->source); })()), "mappedField", [], "any", false, false, false, 56))))))), "attributes" => ["data-toggle" => "tooltip", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.field.mapped.to", ["%object%" =>                 // line 59
(isset($context["objectLabel"]) || array_key_exists("objectLabel", $context) ? $context["objectLabel"] : (function () { throw new RuntimeError('Variable "objectLabel" does not exist.', 59, $this->source); })())])]]]]));
                // line 63
                yield "    ";
            }
            // line 64
            yield "
    ";
            // line 65
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "properties", [], "any", false, true, false, 65), "multiple", [], "any", true, true, false, 65) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 65, $this->source); })()), "properties", [], "any", false, false, false, 65), "multiple", [], "any", false, false, false, 65) == 1))) {
                // line 66
                yield "    <!-- Multiple -->
        ";
                // line 67
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 67)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.form.multiple", "icon" => "ri-list-check-2", "icon_only" => true, "color" => "blue"]]]));
                // line 77
                yield "    ";
            }
            // line 78
            yield "
    ";
            // line 79
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "alwaysDisplay", [], "any", true, true, false, 79) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 79, $this->source); })()), "alwaysDisplay", [], "any", false, false, false, 79))) {
                // line 80
                yield "    ";
                if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 80, $this->source); })()), "alwaysDisplay", [], "any", false, false, false, 80) == 1)) {
                    // line 81
                    yield "    <!-- Always display -->
        ";
                    // line 82
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 82)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.form.always_display", "icon" => "ri-eye-fill", "icon_only" => true, "color" => "blue"]]]));
                    // line 92
                    yield "        ";
                }
                // line 93
                yield "    ";
            } else {
                // line 94
                yield "        ";
                if ((((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "showWhenValueExists", [], "any", true, true, false, 94) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 94, $this->source); })()), "showWhenValueExists", [], "any", false, false, false, 94) == 0)) && ( !CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "type", [], "any", true, true, false, 94) || !CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 94, $this->source); })()), "type", [], "any", false, false, false, 94), ["button", "captcha", "freehtml", "freetext", "pagebreak", "file"]))) &&  !(isset($context["isConditional"]) || array_key_exists("isConditional", $context) ? $context["isConditional"] : (function () { throw new RuntimeError('Variable "isConditional" does not exist.', 94, $this->source); })()))) {
                    // line 95
                    yield "        <!-- Show when value exists -->
            ";
                    // line 96
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 96)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.form.hide_when_value_exists", "icon" => "ri-eye-close-fill", "icon_only" => true, "color" => "blue"]]]));
                    // line 106
                    yield "        ";
                }
                // line 107
                yield "
        ";
                // line 108
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "showAfterXSubmissions", [], "any", true, true, false, 108) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 108, $this->source); })()), "showAfterXSubmissions", [], "any", false, false, false, 108)))) {
                    // line 109
                    yield "        <!-- Show after X submissions -->
        ";
                    // line 110
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 110)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                     // line 113
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 113, $this->source); })()), "showAfterXSubmissions", [], "any", false, false, false, 113), "icon" => "ri-forward-end-mini-fill", "color" => "blue", "attributes" => ["data-toggle" => "tooltip", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.hide.if.submission.count", ["%count%" => CoreExtension::getAttribute($this->env, $this->source,                     // line 118
(isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 118, $this->source); })()), "showAfterXSubmissions", [], "any", false, false, false, 118)])]]]]));
                    // line 123
                    yield "        ";
                }
                // line 124
                yield "    ";
            }
            // line 125
            yield "
    ";
            // line 126
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "isAutoFill", [], "any", true, true, false, 126) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 126, $this->source); })()), "isAutoFill", [], "any", false, false, false, 126) == 1))) {
                // line 127
                yield "    <!-- Auto fill -->
    ";
                // line 128
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 128)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.form.auto_fill", "icon" => "ri-sparkling-fill", "icon_only" => true, "color" => "blue"]]]));
                // line 138
                yield "    ";
            }
            // line 139
            yield "
    ";
            // line 140
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "properties", [], "any", false, true, false, 140), "public", [], "any", true, true, false, 140) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 140, $this->source); })()), "properties", [], "any", false, false, false, 140), "public", [], "any", false, false, false, 140) == 1))) {
                // line 141
                yield "    <!-- Public -->
        ";
                // line 142
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 142)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.file.public", "icon" => "ri-global-fill", "icon_only" => true, "color" => "blue"]]]));
                // line 152
                yield "    ";
            }
            // line 153
            yield "
    ";
            // line 154
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "properties", [], "any", false, true, false, 154), "profile_image", [], "any", true, true, false, 154) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 154, $this->source); })()), "properties", [], "any", false, false, false, 154), "profile_image", [], "any", false, false, false, 154) == 1))) {
                // line 155
                yield "    <!-- Set as profile image -->
        ";
                // line 156
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 156)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.file.set_as_profile_image", "icon" => "ri-user-smile-fill", "icon_only" => true, "color" => "blue"]]]));
                // line 166
                yield "    ";
            }
            // line 167
            yield "
    ";
            // line 168
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "validation", [], "any", false, true, false, 168), "international", [], "any", true, true, false, 168) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 168, $this->source); })()), "validation", [], "any", false, false, false, 168), "international", [], "any", false, false, false, 168) == 1))) {
                // line 169
                yield "    <!-- International phone number -->
        ";
                // line 170
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 170)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.type.tel.international", "icon" => "ri-earth-fill", "icon_only" => true, "color" => "blue"]]]));
                // line 180
                yield "    ";
            }
            // line 181
            yield "
    ";
            // line 182
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "validation", [], "any", false, true, false, 182), "blockfreeemail", [], "any", true, true, false, 182) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 182, $this->source); })()), "validation", [], "any", false, false, false, 182), "blockfreeemail", [], "any", false, false, false, 182) == 1))) {
                // line 183
                yield "    <!-- Blocked free email providers -->
        ";
                // line 184
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 184)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.form.field.type.email.blocked_free_providers", "icon" => "ri-mail-forbid-fill", "icon_only" => true, "color" => "blue"]]]));
                // line 194
                yield "    ";
            }
            // line 195
            yield "
    ";
            // line 196
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["field"] ?? null), "isRequired", [], "any", true, true, false, 196) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 196, $this->source); })()), "isRequired", [], "any", false, false, false, 196) == 1))) {
                // line 197
                yield "    <!-- Required -->
    ";
                // line 198
                yield from $this->load("@MauticCore/Helper/_tag.html.twig", 198)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => "mautic.core.required", "icon" => "ri-asterisk", "color" => "red", "icon_only" => true, "attributes" => ["class" => "ml-a"]]]]));
                // line 211
                yield "    ";
            }
            // line 212
            yield "
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 214
        yield "
";
        // line 215
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim((isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 215, $this->source); })())))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 216
            yield "    <div class=\"d-flex ml-sm mr-sm mt-xs as-stretch gap-3 ai-center\">
        ";
            // line 217
            yield (isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 217, $this->source); })());
            yield "
    </div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Builder/_labels.html.twig";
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
        return array (  241 => 217,  238 => 216,  236 => 215,  233 => 214,  228 => 212,  225 => 211,  223 => 198,  220 => 197,  218 => 196,  215 => 195,  212 => 194,  210 => 184,  207 => 183,  205 => 182,  202 => 181,  199 => 180,  197 => 170,  194 => 169,  192 => 168,  189 => 167,  186 => 166,  184 => 156,  181 => 155,  179 => 154,  176 => 153,  173 => 152,  171 => 142,  168 => 141,  166 => 140,  163 => 139,  160 => 138,  158 => 128,  155 => 127,  153 => 126,  150 => 125,  147 => 124,  144 => 123,  142 => 118,  141 => 113,  140 => 110,  137 => 109,  135 => 108,  132 => 107,  129 => 106,  127 => 96,  124 => 95,  121 => 94,  118 => 93,  115 => 92,  113 => 82,  110 => 81,  107 => 80,  105 => 79,  102 => 78,  99 => 77,  97 => 67,  94 => 66,  92 => 65,  89 => 64,  86 => 63,  84 => 59,  83 => 56,  82 => 55,  81 => 54,  80 => 53,  79 => 50,  76 => 49,  73 => 48,  71 => 47,  68 => 46,  66 => 45,  63 => 44,  60 => 43,  58 => 35,  57 => 34,  56 => 33,  55 => 30,  52 => 29,  50 => 28,  47 => 27,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Builder/_labels.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Builder/_labels.html.twig");
    }
}
