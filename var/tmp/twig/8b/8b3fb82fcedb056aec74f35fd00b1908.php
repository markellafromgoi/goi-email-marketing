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

/* @bundles/CoreBundle/Translation/TranslatorLoader.php */
class __TwigTemplate_d23701203cab533e569f2b4f144730db extends Template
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
        yield "<?php

declare(strict_types=1);

namespace Mautic\\CoreBundle\\Translation;

/**
 * This cannot be refactored to a decorator as we are changing a protected method. Let\x27s hope it will get better in Symfony 8.
 *
 * @phpstan-ignore-next-line class.extendsFinalByPhpDoc
 */
class TranslatorLoader extends \\Symfony\\Bundle\\FrameworkBundle\\Translation\\Translator
{
    protected function loadCatalogue(string \$locale): void
    {
        if (\x27en_US\x27 !== \$locale) {
            // Always force en_US so that it\x27s available for fallback
            \$this->addResource(\x27mautic\x27, null, \x27en_US\x27, \x27messages\x27);
        }

        \$this->addResource(\x27mautic\x27, null, \$locale, \x27messages\x27);

        parent::loadCatalogue(\$locale);
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Translation/TranslatorLoader.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Translation/TranslatorLoader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Translation/TranslatorLoader.php");
    }
}
