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

/* @MauticAsset/Action/asset.html.twig */
class __TwigTemplate_0e0e31ea827fc0e8369ad0d1edf3c324 extends Template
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
            'action_label' => [$this, 'block_action_label'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@MauticForm/Action/base_form_action.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        $context["footerContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 4
            yield "    ";
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 4), "asset", [], "any", true, true, false, 4)) {
                // line 5
                yield "        ";
                if (((null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 5, $this->source); })()), "properties", [], "any", false, false, false, 5), "asset", [], "any", false, false, false, 5)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "properties", [], "any", false, true, false, 5), "category", [], "any", true, true, false, 5))) {
                    // line 6
                    yield "            <!-- Using last asset from category -->
            ";
                    // line 7
                    $context["category"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntity("Mautic\\CategoryBundle\\Entity\\Category", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 7, $this->source); })()), "properties", [], "any", false, false, false, 7), "category", [], "any", false, false, false, 7));
                    // line 8
                    yield "            ";
                    $context["categoryName"] = (((($tmp = (isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 8, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["category"]) || array_key_exists("category", $context) ? $context["category"] : (function () { throw new RuntimeError('Variable "category" does not exist.', 8, $this->source); })()), "title", [], "any", false, false, false, 8)) : (""));
                    // line 9
                    yield "
            ";
                    // line 10
                    yield from $this->load("@MauticCore/Helper/_tag.html.twig", 10)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.field.asset.use_category", ["%category_name%" =>                     // line 13
(isset($context["categoryName"]) || array_key_exists("categoryName", $context) ? $context["categoryName"] : (function () { throw new RuntimeError('Variable "categoryName" does not exist.', 13, $this->source); })())]), "icon" => "ri-folder-line", "color" => "warm-gray", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_asset_index"), "target" => "_blank"]]]]));
                    // line 23
                    yield "        ";
                } elseif ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 23, $this->source); })()), "properties", [], "any", false, false, false, 23), "asset", [], "any", false, false, false, 23))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 24
                    yield "            <!-- Specific asset selected -->
            ";
                    // line 25
                    $context["asset"] = $this->extensions['Mautic\CoreBundle\Twig\Helper\EntityHelper']->getEntity("Mautic\\AssetBundle\\Entity\\Asset", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 25, $this->source); })()), "properties", [], "any", false, false, false, 25), "asset", [], "any", false, false, false, 25));
                    // line 26
                    yield "            ";
                    if ((($tmp = (isset($context["asset"]) || array_key_exists("asset", $context) ? $context["asset"] : (function () { throw new RuntimeError('Variable "asset" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 27
                        yield "                ";
                        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 27)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source,                         // line 30
(isset($context["asset"]) || array_key_exists("asset", $context) ? $context["asset"] : (function () { throw new RuntimeError('Variable "asset" does not exist.', 30, $this->source); })()), "title", [], "any", false, false, false, 30), "icon" => "ri-file-line", "color" => "warm-gray", "attributes" => (((($tmp = $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("asset:assets:viewother")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_asset_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 34
(isset($context["asset"]) || array_key_exists("asset", $context) ? $context["asset"] : (function () { throw new RuntimeError('Variable "asset" does not exist.', 34, $this->source); })()), "id", [], "any", false, false, false, 34)]), "target" => "_blank"]) : ([]))]]]));
                        // line 40
                        yield "            ";
                    }
                    // line 41
                    yield "        ";
                }
                // line 42
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 1
        $this->parent = $this->load("@MauticForm/Action/base_form_action.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 45
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_label(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 46
        yield "    ";
        yield (isset($context["footerContent"]) || array_key_exists("footerContent", $context) ? $context["footerContent"] : (function () { throw new RuntimeError('Variable "footerContent" does not exist.', 46, $this->source); })());
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticAsset/Action/asset.html.twig";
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
        return array (  108 => 46,  101 => 45,  96 => 1,  91 => 42,  88 => 41,  85 => 40,  83 => 34,  82 => 30,  80 => 27,  77 => 26,  75 => 25,  72 => 24,  69 => 23,  67 => 13,  66 => 10,  63 => 9,  60 => 8,  58 => 7,  55 => 6,  52 => 5,  49 => 4,  47 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticAsset/Action/asset.html.twig", "/var/www/html/mautic/app/bundles/AssetBundle/Resources/views/Action/asset.html.twig");
    }
}
