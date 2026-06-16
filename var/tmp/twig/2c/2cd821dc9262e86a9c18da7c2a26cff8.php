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

/* @MauticCore/Modules/suggested-actions.html.twig */
class __TwigTemplate_79062fc22cdb1493db83e5d600591d80 extends Template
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
        if (((((isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 1, $this->source); })()) || (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 1, $this->source); })())) && ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 1, $this->source); })()), "isVariant", [], "any", false, false, false, 1) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 1, $this->source); })()), "isVariant", [true], "method", false, false, false, 1)) || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 1, $this->source); })()), "isTranslation", [], "any", false, false, false, 1) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 1, $this->source); })()), "isTranslation", [true], "method", false, false, false, 1)))) || (( !(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 1, $this->source); })()) &&  !(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 1, $this->source); })())) && (isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 1, $this->source); })())))) {
            // line 2
            yield "<div class=\"pa-md mt-80\">
    ";
            // line 3
            $context["cards"] = [];
            // line 4
            yield "    
    ";
            // line 5
            if ((($tmp = (isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 5, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 6
                yield "        ";
                $context["cards"] = Twig\Extension\CoreExtension::merge((isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 6, $this->source); })()), [["heading" => "mautic.core.ab_test.create", "copy" => ((( !                // line 8
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 8, $this->source); })()) &&  !(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 8, $this->source); })()))) ? ("mautic.core.ab_test.create.description") : (null)), "pictogram" => "pilot-test", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath((("mautic_" .                 // line 10
(isset($context["routeBase"]) || array_key_exists("routeBase", $context) ? $context["routeBase"] : (function () { throw new RuntimeError('Variable "routeBase" does not exist.', 10, $this->source); })())) . "_action"), ["objectAction" => "abtest", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10)]), "attributes" => ["data-toggle" => "ajax"]]]);
                // line 15
                yield "    ";
            }
            // line 16
            yield "    
    ";
            // line 17
            $context["cards"] = Twig\Extension\CoreExtension::merge((isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 17, $this->source); })()), [["heading" => "mautic.core.translation.create", "copy" => ((( !            // line 19
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 19, $this->source); })()) &&  !(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 19, $this->source); })()))) ? ("mautic.core.translation.create.description") : (null)), "pictogram" => "language--translation", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath((("mautic_" .             // line 21
(isset($context["routeBase"]) || array_key_exists("routeBase", $context) ? $context["routeBase"] : (function () { throw new RuntimeError('Variable "routeBase" does not exist.', 21, $this->source); })())) . "_action"), ["objectAction" => "clone", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 21, $this->source); })()), "id", [], "any", false, false, false, 21)]), "attributes" => ["data-toggle" => "ajax"]]]);
            // line 26
            yield "    
    ";
            // line 27
            if ((array_key_exists("additionalCards", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["additionalCards"]) || array_key_exists("additionalCards", $context) ? $context["additionalCards"] : (function () { throw new RuntimeError('Variable "additionalCards" does not exist.', 27, $this->source); })())))) {
                // line 28
                yield "        ";
                $context["cards"] = Twig\Extension\CoreExtension::merge((isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 28, $this->source); })()), (isset($context["additionalCards"]) || array_key_exists("additionalCards", $context) ? $context["additionalCards"] : (function () { throw new RuntimeError('Variable "additionalCards" does not exist.', 28, $this->source); })()));
                // line 29
                yield "    ";
            }
            // line 30
            yield "    
    ";
            // line 31
            $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 32
                yield "    ";
                yield from $this->load("@MauticCore/Components/card-group.html.twig", 32)->unwrap()->yield(CoreExtension::merge($context, ["type" => ((( !                // line 33
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 33, $this->source); })()) &&  !(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 33, $this->source); })()))) ? ("pictogram") : ("link")), "gridMode" => "narrow", "cardsPerRow" => 3, "cards" =>                 // line 36
(isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 36, $this->source); })())]));
                // line 38
                yield "    ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 39
            yield "    
    ";
            // line 40
            yield from $this->load("@MauticCore/Components/content-block.html.twig", 40)->unwrap()->yield(CoreExtension::merge($context, ["subheading" => "mautic.core.suggested_actions", "childContainer" =>             // line 42
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 42, $this->source); })())]));
            // line 44
            yield "</div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Modules/suggested-actions.html.twig";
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
        return array (  100 => 44,  98 => 42,  97 => 40,  94 => 39,  90 => 38,  88 => 36,  87 => 33,  85 => 32,  83 => 31,  80 => 30,  77 => 29,  74 => 28,  72 => 27,  69 => 26,  67 => 21,  66 => 19,  65 => 17,  62 => 16,  59 => 15,  57 => 10,  56 => 8,  54 => 6,  52 => 5,  49 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Modules/suggested-actions.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Modules/suggested-actions.html.twig");
    }
}
