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

/* @Marketplace/Package/Details/details--tab_details.html.twig */
class __TwigTemplate_a9347c7a00c653c8c016c25adfba5316 extends Template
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
        yield "<div class=\"panel mt-sm\">
    <div class=\"panel-heading\">
        <div class=\"panel-title\">";
        // line 3
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.latest.stable.version", [], "messages");
        yield "</div>
    </div>
    <table class=\"table table-hover mb-0\">
        <tr>
            <th>";
        // line 7
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.version", [], "messages");
        yield "</th>
            <td>
                ";
        // line 9
        if ((($tmp =  !(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "                    <div class=\"text-danger\">
                        ";
            // line 11
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.latest.version.missing", [], "messages");
            // line 12
            yield "                    </div>
                ";
        } else {
            // line 14
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 14, $this->source); })()), "packageBase", [], "any", false, false, false, 14), "repository", [], "any", false, false, false, 14));
            yield "/releases/tag/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 14, $this->source); })()), "version", [], "any", false, false, false, 14));
            yield "\" id=\"latest-version\" target=\"_blank\" rel=\"noopener noreferrer\">
                        <strong>";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 15, $this->source); })()), "version", [], "any", false, false, false, 15), "html", null, true);
            yield "</strong>
                    </a>
                ";
        }
        // line 18
        yield "            </td>
        </tr>
        ";
        // line 20
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 20, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "            <tr>
                <th>";
            // line 22
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.version.release.date", [], "messages");
            yield "</th>
                <td title=\"";
            // line 23
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toText(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 23, $this->source); })()), "time", [], "any", false, false, false, 23));
            yield "\">
                    ";
            // line 24
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 24, $this->source); })()), "time", [], "any", false, false, false, 24));
            yield "
                </td>
            </tr>
            <tr>
                <th>";
            // line 28
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.license", [], "messages");
            yield "</th>
                <td>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 29, $this->source); })()), "license", [], "any", false, false, false, 29), ", "));
            yield "</td>
            </tr>
            ";
            // line 31
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 31, $this->source); })()), "homepage", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 32
                yield "                <tr>
                    <th>";
                // line 33
                yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.homepage", [], "messages");
                yield "</th>
                    <td>";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 34, $this->source); })()), "homepage", [], "any", false, false, false, 34));
                yield "</td>
                </tr>
            ";
            }
            // line 37
            yield "            <tr>
                <th>
                    ";
            // line 39
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.required.packages", [], "messages");
            // line 40
            yield "                    (";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 40, $this->source); })()), "require", [], "any", false, false, false, 40)), "html", null, true);
            yield ")
                </th>
                <td>";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::keys(CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 42, $this->source); })()), "require", [], "any", false, false, false, 42)), ", "));
            yield "</td>
            </tr>
        ";
        }
        // line 45
        yield "    </table>
    </div>

    <div class=\"panel\">
    <div class=\"panel-heading\">
        <div class=\"panel-title\">";
        // line 50
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.all.versions", [], "messages");
        yield "</div>
    </div>
    <table class=\"table table-hover mb-0\">
        <tr>
            <th>";
        // line 54
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.version", [], "messages");
        yield "</th>
            <th>";
        // line 55
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.version.release.date", [], "messages");
        yield "</th>
        </tr>
        ";
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 57, $this->source); })()), "versions", [], "any", false, false, false, 57), "sortByLatest", [], "method", false, false, false, 57));
        foreach ($context['_seq'] as $context["_key"] => $context["version"]) {
            // line 58
            yield "        <tr>
            <td>
                ";
            // line 60
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["version"], "isStable", [], "method", false, false, false, 60) || CoreExtension::getAttribute($this->env, $this->source, $context["version"], "isPreRelease", [], "method", false, false, false, 60))) {
                // line 61
                yield "                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 61, $this->source); })()), "packageBase", [], "any", false, false, false, 61), "repository", [], "any", false, false, false, 61));
                yield "/releases/tag/";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "version", [], "any", false, false, false, 61));
                yield "\" target=\"_blank\" rel=\"noopener noreferrer\" >
                    ";
                // line 62
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["version"], "isStable", [], "method", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 63
                    yield "                        <b>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "version", [], "any", false, false, false, 63));
                    yield "</b>
                    ";
                } else {
                    // line 65
                    yield "                        ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "version", [], "any", false, false, false, 65));
                    yield "
                    ";
                }
                // line 67
                yield "                    </a>
                ";
            } else {
                // line 69
                yield "                    <i>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "version", [], "any", false, false, false, 69));
                yield "</i>
                ";
            }
            // line 71
            yield "            </td>
            <td title=\"";
            // line 72
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toText(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "time", [], "any", false, false, false, 72));
            yield "\">
                ";
            // line 73
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "time", [], "any", false, false, false, 73));
            yield "
            </td>
        </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['version'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 77
        yield "    </table>
    </div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Marketplace/Package/Details/details--tab_details.html.twig";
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
        return array (  229 => 77,  219 => 73,  215 => 72,  212 => 71,  206 => 69,  202 => 67,  196 => 65,  190 => 63,  188 => 62,  181 => 61,  179 => 60,  175 => 58,  171 => 57,  166 => 55,  162 => 54,  155 => 50,  148 => 45,  142 => 42,  136 => 40,  134 => 39,  130 => 37,  124 => 34,  120 => 33,  117 => 32,  115 => 31,  110 => 29,  106 => 28,  99 => 24,  95 => 23,  91 => 22,  88 => 21,  86 => 20,  82 => 18,  76 => 15,  69 => 14,  65 => 12,  63 => 11,  60 => 10,  58 => 9,  53 => 7,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Marketplace/Package/Details/details--tab_details.html.twig", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Resources/views/Package/Details/details--tab_details.html.twig");
    }
}
