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

/* @MauticFocus/Focus/form.html.twig */
class __TwigTemplate_0cb156e9e82ea4662842f41e530df983 extends Template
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
        yield "focus";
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
        yield "  ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 6, $this->source); })()), "id", [], "any", false, false, false, 6)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 7
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.edit", ["%name%" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 7, $this->source); })()), "name", [], "any", false, false, false, 7))]), "html", null, true);
            yield "
  ";
        } else {
            // line 9
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.new"), "html", null, true);
            yield "
  ";
        }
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
        yield "  ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->includeStylesheet("plugins/MauticFocusBundle/Assets/css/focus.css");
        yield "
  ";
        // line 15
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), 'form_start');
        yield "
    <!-- start: box layout -->
    <div class=\"box-layout\">
        <!-- container -->
        <div class=\"col-md-9 height-auto bdr-r pa-md\">
            <div class=\"row\">
                <div class=\"col-md-6\">";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "name", [], "any", false, false, false, 21), 'row');
        yield "</div>
                <div class=\"col-md-6\">";
        // line 22
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "website", [], "any", false, false, false, 22), 'row');
        yield "</div>
            </div>
            <div class=\"row\">
                <div class=\"col-md-12\">";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "description", [], "any", false, false, false, 25), 'row');
        yield "</div>
            </div>
        </div>
        <div class=\"col-md-3 height-auto\">
            <div class=\"pr-lg pl-lg pt-md pb-md\">
                ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "category", [], "any", false, false, false, 30), 'row');
        yield "
                ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "projects", [], "any", false, false, false, 31), 'row');
        yield "
                ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "isPublished", [], "any", false, false, false, 32), 'row');
        yield "
                ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 33, $this->source); })()), "publishUp", [], "any", false, false, false, 33), 'row');
        yield "
                ";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "publishDown", [], "any", false, false, false, 34), 'row');
        yield "
                <hr />
                ";
        // line 36
        yield from $this->load("@MauticCore/FormTheme/Fields/_utm_tags_fields.html.twig", 36)->unwrap()->yield($context);
        // line 37
        yield "            </div>
        </div>
    </div>

    <div class=\"hide builder focus-builder animation--slide-in-down\">
        ";
        // line 42
        $context["previewWebsiteMenu"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 43
            yield "        <!-- Form to get preview URL -->
        <div class=\"website-placeholder well well-lg col-xs-12\">
            <div class=\"row\">
                <div class=\"mautibot-image col-xs-3 text-center\">
                    <img class=\"img-responsive\" style=\"max-height: 125px; margin-left: auto; margin-right: auto;\" src=\"";
            // line 47
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MautibotExtension']->getImage("wave");
            yield "\"/>
                </div>
                <div class=\"col-xs-9 layer-two\">
                    <h4><i class=\"ri-double-quotes-l\"></i> ";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.noresults.tip"), "html", null, true);
            yield "
                        <i class=\"ri-double-quotes-r\"></i></h4>
                    <p class=\"mt-md\">
                        ";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.website_placeholder"), "html", null, true);
            yield "
                    </p>
                    <div class=\"input-group\">
                        <input id=\"websiteUrlPlaceholderInput\" disabled type=\"text\" class=\"form-control\" placeholder=\"https://example.com\">
                        <span class=\"input-group-btn\">
                            <button class=\"btn btn-ghost btn-fetch\" type=\"button\">";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.fetch_snapshot"), "html", null, true);
            yield "</button>
                        </span>
                    </div>
                    <div class=\"help-block hide\"></div>
                </div>
            </div>
        </div>
        ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 66
        yield "        ";
        yield from $this->load("@MauticCore/Components/uishell.html.twig", 66)->unwrap()->yield(CoreExtension::merge($context, ["Header" => ["ariaLabel" => "mautic.focus.builder", "children" => ["HeaderName" => ["prefix" => ((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source,         // line 71
(isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 71, $this->source); })()), "name", [], "any", false, false, false, 71))) ? ("") : ("mautic.focus.focus_item")), "children" => ((CoreExtension::getAttribute($this->env, $this->source,         // line 72
($context["entity"] ?? null), "name", [], "any", true, true, false, 72)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 72, $this->source); })()), "name", [], "any", false, false, false, 72), "mautic.focus.unsaved")) : ("mautic.focus.unsaved"))], "HeaderNavigation" => ["children" => [["HeaderMenuDropdown" => ["menuLinkName" => "mautic.focus.preview", "renderMenuContent" =>         // line 79
(isset($context["previewWebsiteMenu"]) || array_key_exists("previewWebsiteMenu", $context) ? $context["previewWebsiteMenu"] : (function () { throw new RuntimeError('Variable "previewWebsiteMenu" does not exist.', 79, $this->source); })())]]]], "HeaderGlobal" => ["children" => [["HeaderGlobalAction" => ["ariaLabel" => "mautic.core.close.builder", "onClick" => "Mautic.closeFocusBuilder(this);", "renderActionIcon" => "ri-close-line", "className" => "btn-close-builder btn-nospin"]]]]]]]));
        // line 99
        yield "        <div class=\"builder-content\">
            <div class=\"website-preview\">
                <!-- Viewport switcher -->
                <div class=\"viewport-switcher text-center\">
                    <div class=\"btn btn-sm btn-success btn-nospin btn-viewport\" data-viewport=\"desktop\">
                        <i class=\"ri-smartphone-line ri-2x\"></i>
                    </div>
                </div>

                <!-- Website preview block -->
                <div id=\"websiteScreenshot\">
                    <div class=\"screenshot-container text-center\">
                        <div class=\"preview-body center\"></div>
                        <div id=\"websiteCanvas\"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Builder -->
        <div class=\"builder-panel builder-panel-focus\">
            <div class=\"builder-panel-top\">
                <p>
                </p>
            </div>
            ";
        // line 124
        $context["class"] = (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "type", [], "any", false, true, false, 124), "vars", [], "any", false, true, false, 124), "data", [], "any", true, true, false, 124) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 124, $this->source); })()), "type", [], "any", false, false, false, 124), "vars", [], "any", false, false, false, 124), "data", [], "any", false, false, false, 124)))) ? (("focus-type-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 124, $this->source); })()), "type", [], "any", false, false, false, 124), "vars", [], "any", false, false, false, 124), "data", [], "any", false, false, false, 124))) : ("focus-type-all"));
        // line 125
        yield "            ";
        $context["class"] = (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "style", [], "any", false, true, false, 125), "vars", [], "any", false, true, false, 125), "data", [], "any", true, true, false, 125) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 125, $this->source); })()), "style", [], "any", false, false, false, 125), "vars", [], "any", false, false, false, 125), "data", [], "any", false, false, false, 125)))) ? ((((isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 125, $this->source); })()) . " focus-style-") . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 125, $this->source); })()), "style", [], "any", false, false, false, 125), "vars", [], "any", false, false, false, 125), "data", [], "any", false, false, false, 125))) : (((isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 125, $this->source); })()) . " focus-style-all")));
        // line 126
        yield "            <div class=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 126, $this->source); })()), "html", null, true);
        yield "\" style=\"margin-top: 40px;\" id=\"focusFormContent\">
                <!-- start focus type -->
                <div class=\"panel panel-default\" id=\"focusType\">
                    <div class=\"panel-heading\">
                        <h4 class=\"focus-type-header panel-title\">
                            <a role=\"button\" data-toggle=\"collapse\" href=\"#focusTypePanel\" aria-expanded=\"true\" aria-controls=\"focusTypePanel\">
                                <i class=\"ri-focus-2-line\"></i> ";
        // line 132
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type"), "html", null, true);
        yield "
                            </a>
                        </h4>
                    </div>
                    <div id=\"focusTypePanel\" class=\"panel-collapse collapse in\" role=\"tabpanel\">
                        ";
        // line 137
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 137, $this->source); })()), "type", [], "any", false, false, false, 137), 'widget');
        yield "
                        <ul class=\"list-group mb-0\">
                            <li data-focus-type=\"form\" class=\"focus-type list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"ri-2x ri-edit-box-line text-interactive\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 145
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.form"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.form_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>

                            <li class=\"focus-properties focus-form-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>

                            <li data-focus-type=\"notice\" class=\"focus-type list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"ri-2x ri-megaphone-line text-warning\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 159
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.notice"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.notice_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>

                            <li class=\"focus-properties focus-notice-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>

                            <li data-focus-type=\"link\" class=\"focus-type list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"ri-2x ri-corner-up-right-line text-info\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 173
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.link"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 174
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.type.link_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>

                            <li class=\"focus-properties focus-link-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>
                        </ul>
                    </div>

                    <div class=\"hide\" id=\"focusTypeProperties\">
                        ";
        // line 184
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 184, $this->source); })()), "properties", [], "any", false, false, false, 184), "animate", [], "any", false, false, false, 184), 'row');
        yield "
                        ";
        // line 185
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 185, $this->source); })()), "properties", [], "any", false, false, false, 185), "when", [], "any", false, false, false, 185), 'row');
        yield "
                        ";
        // line 186
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 186, $this->source); })()), "properties", [], "any", false, false, false, 186), "timeout", [], "any", false, false, false, 186), 'row');
        yield "
                        ";
        // line 187
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 187, $this->source); })()), "properties", [], "any", false, false, false, 187), "link_activation", [], "any", false, false, false, 187), 'row');
        yield "
                        ";
        // line 188
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 188, $this->source); })()), "properties", [], "any", false, false, false, 188), "frequency", [], "any", false, false, false, 188), 'row');
        yield "
                        <div class=\"hidden-focus-type-notice\">
                            ";
        // line 190
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 190, $this->source); })()), "properties", [], "any", false, false, false, 190), "stop_after_conversion", [], "any", false, false, false, 190), 'row');
        yield "
                        </div>
                        ";
        // line 192
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 192, $this->source); })()), "properties", [], "any", false, false, false, 192), "stop_after_close", [], "any", false, false, false, 192), 'row');
        yield "
                    </div>
                </div>
                <!-- end focus type -->

                <!-- start focus type tab -->
                <div class=\"panel panel-default\" id=\"focusStyle\">
                    <div class=\"panel-heading\">
                        <h4 class=\"panel-title focus-style-header\">
                            <a role=\"button\" data-toggle=\"collapse\" href=\"#focusStylePanel\" aria-expanded=\"true\" aria-controls=\"focusStylePanel\">
                                <i class=\"ri-mac-line\"></i> ";
        // line 202
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.style"), "html", null, true);
        yield "
                            </a>
                        </h4>
                    </div>
                    <div id=\"focusStylePanel\" class=\"panel-collapse collapse\" role=\"tabpanel\">
                        <ul class=\"list-group mb-0\">
                            <li data-focus-style=\"bar\" class=\"focus-style visible-focus-style-bar list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"pl-2 ri-2x ri-subtract-line text-interactive\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 214
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.bar"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 215
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.bar_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>
                            <li class=\"focus-properties focus-bar-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>

                            <li data-focus-style=\"modal\" class=\"focus-style visible-focus-style-modal list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"ri-2x ri-file-list-2-line text-warning\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 227
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.modal"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 228
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.modal_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>
                            <li class=\"focus-properties focus-modal-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>

                            <li data-focus-style=\"notification\" class=\"focus-style visible-focus-style-notification list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"pl-2 ri-2x ri-information-2-line text-info\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 240
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.notification"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 241
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.notification_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>
                            <li class=\"focus-properties focus-notification-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li>

                            <li data-focus-style=\"page\" class=\"focus-style visible-focus-style-page list-group-item pl-sm pr-sm\">
                                <div class=\"row\">
                                    <div class=\"col-xs-2\">
                                        <i class=\"pl-2 ri-2x ri-square-line text-danger\"></i>
                                    </div>
                                    <div class=\"col-xs-10\">
                                        <h4 class=\"list-group-heading\">";
        // line 253
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.page"), "html", null, true);
        yield "</h4>
                                        <p class=\"list-group-item-heading small\">";
        // line 254
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style.page_description"), "html", null, true);
        yield "</p>
                                    </div>
                                </div>
                            </li>
                            <!-- <li class=\"focus-properties focus-page-properties list-group-item pl-sm pr-sm\" style=\"display: none;\"></li> -->
                        </ul>
                    </div>

                    <div class=\"hide\" id=\"focusStyleProperties\">
                        <!-- bar type properties -->
                        <div class=\"focus-hide visible-focus-style-bar\">
                            ";
        // line 265
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 265, $this->source); })()), "properties", [], "any", false, false, false, 265), "bar", [], "any", false, false, false, 265), "allow_hide", [], "any", false, false, false, 265), 'row');
        yield "
                            ";
        // line 266
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 266, $this->source); })()), "properties", [], "any", false, false, false, 266), "bar", [], "any", false, false, false, 266), "push_page", [], "any", false, false, false, 266), 'row');
        yield "
                            ";
        // line 267
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 267, $this->source); })()), "properties", [], "any", false, false, false, 267), "bar", [], "any", false, false, false, 267), "sticky", [], "any", false, false, false, 267), 'row');
        yield "
                            ";
        // line 268
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 268, $this->source); })()), "properties", [], "any", false, false, false, 268), "bar", [], "any", false, false, false, 268), "placement", [], "any", false, false, false, 268), 'row');
        yield "
                            ";
        // line 269
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 269, $this->source); })()), "properties", [], "any", false, false, false, 269), "bar", [], "any", false, false, false, 269), "size", [], "any", false, false, false, 269), 'row');
        yield "
                        </div>

                        <!-- modal type properties -->
                        <div class=\"focus-hide visible-focus-style-modal\">
                            ";
        // line 274
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 274, $this->source); })()), "properties", [], "any", false, false, false, 274), "modal", [], "any", false, false, false, 274), "placement", [], "any", false, false, false, 274), 'row');
        yield "
                        </div>

                        <!-- notifications type properties -->
                        <div class=\"focus-hide visible-focus-style-notification\">
                            ";
        // line 279
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 279, $this->source); })()), "properties", [], "any", false, false, false, 279), "notification", [], "any", false, false, false, 279), "placement", [], "any", false, false, false, 279), 'row');
        yield "
                        </div>

                        <!-- page type properties -->
                        <!-- <div class=\"focus-hide visible-focus-style-page\"></div> -->
                    </div>
                </div>
                <!-- end focus style -->

                <!-- start focus colors -->
                <div class=\"panel panel-default\" id=\"focusColors\">
                    <div class=\"panel-heading\">
                        <h4 class=\"panel-title\">
                            <a role=\"button\" data-toggle=\"collapse\" href=\"#focusColorsPanel\" aria-expanded=\"true\" aria-controls=\"focusColorsPanel\">
                                <i class=\"ri-paint-brush-line\"></i> ";
        // line 293
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.tab.focus_colors"), "html", null, true);
        yield "
                            </a>
                        </h4>
                    </div>
                    <div id=\"focusColorsPanel\" class=\"panel-collapse collapse\" role=\"tabpanel\">
                        <div class=\"panel-body pa-xs\">
                            <div class=\"row\">
                                <div class=\"form-group col-xs-12 \">
                                    ";
        // line 301
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 301, $this->source); })()), "properties", [], "any", false, false, false, 301), "colors", [], "any", false, false, false, 301), "primary", [], "any", false, false, false, 301), 'label');
        yield "
                                    <div class=\"input-group\">
                                        ";
        // line 303
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 303, $this->source); })()), "properties", [], "any", false, false, false, 303), "colors", [], "any", false, false, false, 303), "primary", [], "any", false, false, false, 303), 'widget');
        yield "
                                        <span class=\"input-group-btn\">
                                        <button data-dropper=\"focus_properties_colors_primary\" class=\"btn btn-ghost btn-nospin btn-dropper\" type=\"button\"><i class=\"ri-dropper-line\"></i></button>
                                    </span>
                                    </div>
                                    <div class=\"mt-xs site-color-list hide\" id=\"primary_site_colors\"></div>
                                    ";
        // line 309
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 309, $this->source); })()), "properties", [], "any", false, false, false, 309), "colors", [], "any", false, false, false, 309), "primary", [], "any", false, false, false, 309), 'errors');
        yield "
                                </div>
                            </div>

                            <div class=\"row\">
                                <div class=\"form-group col-xs-12 \">
                                    ";
        // line 315
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 315, $this->source); })()), "properties", [], "any", false, false, false, 315), "colors", [], "any", false, false, false, 315), "text", [], "any", false, false, false, 315), 'label');
        yield "
                                    <div class=\"input-group\">
                                        ";
        // line 317
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 317, $this->source); })()), "properties", [], "any", false, false, false, 317), "colors", [], "any", false, false, false, 317), "text", [], "any", false, false, false, 317), 'widget');
        yield "
                                        <span class=\"input-group-btn\">
                                        <button data-dropper=\"focus_properties_colors_text\" class=\"btn btn-ghost btn-nospin btn-dropper\" type=\"button\"><i class=\"ri-dropper-line\"></i></button>
                                    </span>
                                    </div>
                                    <div class=\"mt-xs site-color-list hide\" id=\"text_site_colors\"></div>
                                    ";
        // line 323
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 323, $this->source); })()), "properties", [], "any", false, false, false, 323), "colors", [], "any", false, false, false, 323), "text", [], "any", false, false, false, 323), 'errors');
        yield "
                                </div>
                            </div>

                            <div class=\"hidden-focus-type-notice\">

                                <div class=\"row\">
                                    <div class=\"form-group col-xs-12 \">
                                        ";
        // line 331
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 331, $this->source); })()), "properties", [], "any", false, false, false, 331), "colors", [], "any", false, false, false, 331), "button", [], "any", false, false, false, 331), 'label');
        yield "
                                        <div class=\"input-group\">
                                            ";
        // line 333
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 333, $this->source); })()), "properties", [], "any", false, false, false, 333), "colors", [], "any", false, false, false, 333), "button", [], "any", false, false, false, 333), 'widget');
        yield "
                                            <span class=\"input-group-btn\">
                                        <button data-dropper=\"focus_properties_colors_button\" class=\"btn btn-ghost btn-nospin btn-dropper\" type=\"button\"><i class=\"ri-dropper-line\"></i></button>
                                    </span>
                                        </div>
                                        <div class=\"mt-xs site-color-list hide\" id=\"button_site_colors\"></div>
                                        ";
        // line 339
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 339, $this->source); })()), "properties", [], "any", false, false, false, 339), "colors", [], "any", false, false, false, 339), "button", [], "any", false, false, false, 339), 'errors');
        yield "
                                    </div>
                                </div>

                                <div class=\"row\">
                                    <div class=\"form-group col-xs-12 \">
                                        ";
        // line 345
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 345, $this->source); })()), "properties", [], "any", false, false, false, 345), "colors", [], "any", false, false, false, 345), "button_text", [], "any", false, false, false, 345), 'label');
        yield "
                                        <div class=\"input-group\">
                                            ";
        // line 347
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 347, $this->source); })()), "properties", [], "any", false, false, false, 347), "colors", [], "any", false, false, false, 347), "button_text", [], "any", false, false, false, 347), 'widget');
        yield "
                                            <span class=\"input-group-btn\">
                                        <button data-dropper=\"focus_properties_colors_button_text\" class=\"btn btn-ghost btn-nospin btn-dropper\" type=\"button\"><i class=\"ri-dropper-line\"></i></button>
                                    </span>
                                        </div>
                                        <div class=\"mt-xs site-color-list hide\" id=\"button_text_site_colors\"></div>
                                        ";
        // line 353
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 353, $this->source); })()), "properties", [], "any", false, false, false, 353), "colors", [], "any", false, false, false, 353), "button_text", [], "any", false, false, false, 353), 'errors');
        yield "
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end focus colors -->

                <!-- start focus content -->
                <div class=\"panel panel-default\" id=\"focusContent\">
                    <div class=\"panel-heading\">
                        <h4 class=\"panel-title\">
                            <a role=\"button\" data-toggle=\"collapse\" href=\"#focusContentPanel\" aria-expanded=\"true\" aria-controls=\"focusContentPanel\">
                                <i class=\"ri-newspaper-line\"></i> ";
        // line 367
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.tab.focus_content"), "html", null, true);
        yield "
                            </a>
                        </h4>
                    </div>
                    <div id=\"focusContentPanel\" class=\"panel-collapse collapse\" role=\"tabpanel\">
                        <div class=\"panel-body pa-xs\">
                            ";
        // line 373
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 373, $this->source); })()), "html_mode", [], "any", false, false, false, 373), 'row');
        yield "
                            ";
        // line 374
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 374, $this->source); })()), "editor", [], "any", false, false, false, 374), 'row');
        yield "
                            ";
        // line 375
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 375, $this->source); })()), "html", [], "any", false, false, false, 375), 'row');
        yield "
                            ";
        // line 376
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 376, $this->source); })()), "properties", [], "any", false, false, false, 376), "content", [], "any", false, false, false, 376), "headline", [], "any", false, false, false, 376), 'row');
        yield "
                            <div class=\"hidden-focus-style-bar\">
                                ";
        // line 378
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 378, $this->source); })()), "properties", [], "any", false, false, false, 378), "content", [], "any", false, false, false, 378), "tagline", [], "any", false, false, false, 378), 'row');
        yield "
                            </div>
                            ";
        // line 380
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 380, $this->source); })()), "properties", [], "any", false, false, false, 380), "content", [], "any", false, false, false, 380), "font", [], "any", false, false, false, 380), 'row');
        yield "

                            <!-- form type properties -->
                            <div class=\"focus-hide visible-focus-type-form\">
                                <div class=\"col-sm-12\" id=\"focusFormAlert\" data-hide-on=\x27{\"focus_html_mode_0\":\"checked\"}\x27>
                                    <div class=\"alert alert-info\">
                                        ";
        // line 386
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form_token.instructions"));
        yield "
                                    </div>
                                </div>
                                ";
        // line 389
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 389, $this->source); })()), "form", [], "any", false, false, false, 389), 'row');
        yield "
                            </div>

                            <!-- link type properties -->
                            <div class=\"focus-hide visible-focus-type-link\">
                                ";
        // line 394
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 394, $this->source); })()), "properties", [], "any", false, false, false, 394), "content", [], "any", false, false, false, 394), "link_text", [], "any", false, false, false, 394), 'row');
        yield "
                                ";
        // line 395
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 395, $this->source); })()), "properties", [], "any", false, false, false, 395), "content", [], "any", false, false, false, 395), "link_url", [], "any", false, false, false, 395), 'row');
        yield "
                                ";
        // line 396
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 396, $this->source); })()), "properties", [], "any", false, false, false, 396), "content", [], "any", false, false, false, 396), "link_new_window", [], "any", false, false, false, 396), 'row');
        yield "
                            </div>

                            ";
        // line 399
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 399, $this->source); })()), "properties", [], "any", false, false, false, 399), "content", [], "any", false, false, false, 399), "css", [], "any", false, false, false, 399), 'row');
        yield "
                        </div>
                    </div>
                </div>
                <!-- end focus content -->

            </div>
        </div>
    </div>

  ";
        // line 409
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 409, $this->source); })()), 'form_end');
        yield "
";
        // line 410
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->includeScript("plugins/MauticFocusBundle/Assets/js/focus.js");
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticFocus/Focus/form.html.twig";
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
        return array (  698 => 410,  694 => 409,  681 => 399,  675 => 396,  671 => 395,  667 => 394,  659 => 389,  653 => 386,  644 => 380,  639 => 378,  634 => 376,  630 => 375,  626 => 374,  622 => 373,  613 => 367,  596 => 353,  587 => 347,  582 => 345,  573 => 339,  564 => 333,  559 => 331,  548 => 323,  539 => 317,  534 => 315,  525 => 309,  516 => 303,  511 => 301,  500 => 293,  483 => 279,  475 => 274,  467 => 269,  463 => 268,  459 => 267,  455 => 266,  451 => 265,  437 => 254,  433 => 253,  418 => 241,  414 => 240,  399 => 228,  395 => 227,  380 => 215,  376 => 214,  361 => 202,  348 => 192,  343 => 190,  338 => 188,  334 => 187,  330 => 186,  326 => 185,  322 => 184,  309 => 174,  305 => 173,  289 => 160,  285 => 159,  269 => 146,  265 => 145,  254 => 137,  246 => 132,  236 => 126,  233 => 125,  231 => 124,  204 => 99,  202 => 79,  201 => 72,  200 => 71,  198 => 66,  186 => 58,  178 => 53,  172 => 50,  166 => 47,  160 => 43,  158 => 42,  151 => 37,  149 => 36,  144 => 34,  140 => 33,  136 => 32,  132 => 31,  128 => 30,  120 => 25,  114 => 22,  110 => 21,  101 => 15,  96 => 14,  89 => 13,  80 => 9,  74 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticFocus/Focus/form.html.twig", "/var/www/html/mautic/plugins/MauticFocusBundle/Resources/views/Focus/form.html.twig");
    }
}
