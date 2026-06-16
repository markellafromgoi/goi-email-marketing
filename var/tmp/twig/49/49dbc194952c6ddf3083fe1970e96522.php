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

/* @MauticCore/Helper/theme_select.html.twig */
class __TwigTemplate_2d47e137d349321cba48cac8ecaf21bd extends Template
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
        // line 7
        $context["codeMode"] = "mautic_code_mode";
        // line 8
        $context["isCodeMode"] = ((isset($context["active"]) || array_key_exists("active", $context) ? $context["active"] : (function () { throw new RuntimeError('Variable "active" does not exist.', 8, $this->source); })()) == (isset($context["codeMode"]) || array_key_exists("codeMode", $context) ? $context["codeMode"] : (function () { throw new RuntimeError('Variable "codeMode" does not exist.', 8, $this->source); })()));
        // line 9
        if ((($tmp = (isset($context["themes"]) || array_key_exists("themes", $context) ? $context["themes"] : (function () { throw new RuntimeError('Variable "themes" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "  <div class=\"row\">

      ";
            // line 12
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["themes"]) || array_key_exists("themes", $context) ? $context["themes"] : (function () { throw new RuntimeError('Variable "themes" does not exist.', 12, $this->source); })()));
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
            foreach ($context['_seq'] as $context["themeKey"] => $context["themeInfo"]) {
                // line 13
                yield "          ";
                $context["isSelected"] = ((isset($context["active"]) || array_key_exists("active", $context) ? $context["active"] : (function () { throw new RuntimeError('Variable "active" does not exist.', 13, $this->source); })()) === $context["themeKey"]);
                // line 14
                yield "          ";
                if ((( !(isset($context["isSelected"]) || array_key_exists("isSelected", $context) ? $context["isSelected"] : (function () { throw new RuntimeError('Variable "isSelected" does not exist.', 14, $this->source); })()) ||  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "config", [], "any", false, true, false, 14), "features", [], "any", true, true, false, 14)) || CoreExtension::inFilter((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 14, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "config", [], "any", false, false, false, 14), "features", [], "any", false, false, false, 14)))) {
                    // line 15
                    yield "            ";
                    if ($this->env->getTest('file')->getCallable()((((CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "dir", [], "any", false, false, false, 15) . "/thumbnail_") . (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 15, $this->source); })())) . ".png"))) {
                        // line 16
                        yield "                ";
                        [$context["thumbnailName"], $context["hasThumbnail"]] =                         [(("thumbnail_" . (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 16, $this->source); })())) . ".png"), true];
                        // line 17
                        yield "            ";
                    } else {
                        // line 18
                        yield "                ";
                        $context["thumbnailName"] = "thumbnail.png";
                        // line 19
                        yield "                ";
                        $context["hasThumbnail"] = $this->env->getFunction('is_file')->getCallable()(((CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "dir", [], "any", false, false, false, 19) . "/") . (isset($context["thumbnailName"]) || array_key_exists("thumbnailName", $context) ? $context["thumbnailName"] : (function () { throw new RuntimeError('Variable "thumbnailName" does not exist.', 19, $this->source); })())));
                        // line 20
                        yield "            ";
                    }
                    // line 21
                    yield "            ";
                    $context["thumbnailUrl"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl(((((CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "themesLocalDir", [], "any", false, false, false, 21) . "/") . $context["themeKey"]) . "/") . (isset($context["thumbnailName"]) || array_key_exists("thumbnailName", $context) ? $context["thumbnailName"] : (function () { throw new RuntimeError('Variable "thumbnailName" does not exist.', 21, $this->source); })())));
                    // line 22
                    yield "            <div class=\"col-md-3 theme-list ";
                    yield ((Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "visibility", [], "any", false, true, false, 22), "hidden", [], "any", true, true, false, 22)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "visibility", [], "any", false, false, false, 22), "hidden", [], "any", false, false, false, 22), false)) : (false)))) ? ("") : ("hide"));
                    yield "\">
                <div class=\"panel panel-default ";
                    // line 23
                    if ((($tmp = (isset($context["isSelected"]) || array_key_exists("isSelected", $context) ? $context["isSelected"] : (function () { throw new RuntimeError('Variable "isSelected" does not exist.', 23, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "theme-selected";
                    }
                    yield "\">
                    <div class=\"panel-body text-center\">
                        <h3>";
                    // line 25
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "name", [], "any", false, false, false, 25), "html", null, true);
                    yield "</h3>
                        ";
                    // line 26
                    if ((($tmp = (isset($context["hasThumbnail"]) || array_key_exists("hasThumbnail", $context) ? $context["hasThumbnail"] : (function () { throw new RuntimeError('Variable "hasThumbnail" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 27
                        yield "                            <a href=\"#\" data-toggle=\"modal\" data-target=\"#theme-";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["themeKey"], "html", null, true);
                        yield "\">
                                <div style=\"background-image: url(";
                        // line 28
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["thumbnailUrl"]) || array_key_exists("thumbnailUrl", $context) ? $context["thumbnailUrl"] : (function () { throw new RuntimeError('Variable "thumbnailUrl" does not exist.', 28, $this->source); })()), "html", null, true);
                        yield ");background-repeat:no-repeat;background-size:contain; background-position:center; width: 100%; height: 250px\"></div>
                            </a>
                        ";
                    } else {
                        // line 31
                        yield "                            <div class=\"panel-body text-center\" style=\"height: 250px\">
                                <i class=\"ri-file-image-line ri-5x text-secondary\" aria-hidden=\"true\" style=\"padding-top: 75px; color: #E4E4E4;\"></i>
                            </div>
                        ";
                    }
                    // line 35
                    yield "                        ";
                    yield from $this->load("@MauticCore/Helper/button.html.twig", 35)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["href" => "#", "label" => "mautic.core.select", "variant" => "tertiary", "attributes" => ["type" => "button", "data-theme" =>                     // line 43
$context["themeKey"], "class" => ("btn-wide mt-md select-theme-link" . (((($tmp =                     // line 44
(isset($context["isSelected"]) || array_key_exists("isSelected", $context) ? $context["isSelected"] : (function () { throw new RuntimeError('Variable "isSelected" does not exist.', 44, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" hide") : (""))), "onclick" => "mQuery(\x27#dynamic-content-tab\x27).addClass(\x27hidden\x27)"]], ["label" => "mautic.core.form.filters.selected", "variant" => "tertiary", "attributes" => ["type" => "button", "class" => ("btn-wide mt-md select-theme-selected" . (((($tmp =  !                    // line 53
(isset($context["isSelected"]) || array_key_exists("isSelected", $context) ? $context["isSelected"] : (function () { throw new RuntimeError('Variable "isSelected" does not exist.', 53, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" hide") : (""))), "disabled" => ""]]]]));
                    // line 59
                    yield "                    </div>
                </div>
                ";
                    // line 61
                    if ((($tmp = (isset($context["hasThumbnail"]) || array_key_exists("hasThumbnail", $context) ? $context["hasThumbnail"] : (function () { throw new RuntimeError('Variable "hasThumbnail" does not exist.', 61, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 62
                        yield "                    <!-- Modal -->
                    <div class=\"modal fade\" id=\"theme-";
                        // line 63
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["themeKey"], "html", null, true);
                        yield "\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["themeKey"], "html", null, true);
                        yield "\">
                        <div class=\"modal-dialog\" role=\"document\">
                            <div class=\"modal-content\">
                                <div class=\"modal-header\">
                                    <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-label=\"Close\"><span aria-hidden=\"true\">&times;</span></button>
                                    <h4 class=\"modal-title\" id=\"";
                        // line 68
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["themeKey"], "html", null, true);
                        yield "\">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["themeInfo"], "name", [], "any", false, false, false, 68), "html", null, true);
                        yield "</h4>
                                </div>
                                <div class=\"modal-body\">
                                    <div style=\"background-image: url(";
                        // line 71
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["thumbnailUrl"]) || array_key_exists("thumbnailUrl", $context) ? $context["thumbnailUrl"] : (function () { throw new RuntimeError('Variable "thumbnailUrl" does not exist.', 71, $this->source); })()), "html", null, true);
                        yield ");background-repeat:no-repeat;background-size:contain; background-position:center; width: 100%; height: 600px\"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                ";
                    }
                    // line 77
                    yield "            </div>
          ";
                }
                // line 79
                yield "      ";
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
            unset($context['_seq'], $context['themeKey'], $context['themeInfo'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 80
            yield "    <div class=\"col-md-3 theme-list\">
        <div class=\"panel panel-default ";
            // line 81
            if ((($tmp = (isset($context["isCodeMode"]) || array_key_exists("isCodeMode", $context) ? $context["isCodeMode"] : (function () { throw new RuntimeError('Variable "isCodeMode" does not exist.', 81, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "theme-selected";
            }
            yield "\">
            <div class=\"panel-body text-center\">
                <h3>";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.code.mode"), "html", null, true);
            yield "</h3>
                <div class=\"panel-body text-center\" style=\"height: 250px\">
                    <i class=\"ri-code-s-slash-line ri-5x text-secondary\" aria-hidden=\"true\" style=\"padding-top: 75px; color: #E4E4E4;\"></i>
                </div>
                ";
            // line 87
            yield from $this->load("@MauticCore/Helper/button.html.twig", 87)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["href" => "#", "label" => "mautic.core.select", "variant" => "tertiary", "attributes" => ["type" => "button", "data-theme" =>             // line 95
(isset($context["codeMode"]) || array_key_exists("codeMode", $context) ? $context["codeMode"] : (function () { throw new RuntimeError('Variable "codeMode" does not exist.', 95, $this->source); })()), "class" => ("btn-wide mt-md select-theme-link" . (((($tmp =             // line 96
(isset($context["isCodeMode"]) || array_key_exists("isCodeMode", $context) ? $context["isCodeMode"] : (function () { throw new RuntimeError('Variable "isCodeMode" does not exist.', 96, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" hide") : (""))), "onclick" => "mQuery(\x27#dynamic-content-tab\x27).removeClass(\x27hidden\x27)"]], ["label" => "mautic.core.form.filters.selected", "variant" => "tertiary", "attributes" => ["type" => "button", "class" => ("btn-wide mt-md select-theme-selected" . (((($tmp =  !            // line 105
(isset($context["isCodeMode"]) || array_key_exists("isCodeMode", $context) ? $context["isCodeMode"] : (function () { throw new RuntimeError('Variable "isCodeMode" does not exist.', 105, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" hide") : (""))), "disabled" => "disabled"]]]]));
            // line 111
            yield "            </div>
        </div>
    </div>
    <div class=\"clearfix\"></div>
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
        return "@MauticCore/Helper/theme_select.html.twig";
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
        return array (  213 => 111,  211 => 105,  210 => 96,  209 => 95,  208 => 87,  201 => 83,  194 => 81,  191 => 80,  177 => 79,  173 => 77,  164 => 71,  156 => 68,  146 => 63,  143 => 62,  141 => 61,  137 => 59,  135 => 53,  134 => 44,  133 => 43,  131 => 35,  125 => 31,  119 => 28,  114 => 27,  112 => 26,  108 => 25,  101 => 23,  96 => 22,  93 => 21,  90 => 20,  87 => 19,  84 => 18,  81 => 17,  78 => 16,  75 => 15,  72 => 14,  69 => 13,  52 => 12,  48 => 10,  46 => 9,  44 => 8,  42 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Helper/theme_select.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Helper/theme_select.html.twig");
    }
}
