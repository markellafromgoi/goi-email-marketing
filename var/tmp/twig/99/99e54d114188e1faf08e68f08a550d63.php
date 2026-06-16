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

/* @bundles/CoreBundle/Form/DataTransformer/SecondsConversionTransformer.php */
class __TwigTemplate_04cb8a40c13757229662d3bf8c79d4f2 extends Template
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

namespace Mautic\\CoreBundle\\Form\\DataTransformer;

use Symfony\\Component\\Form\\DataTransformerInterface;

/**
 * @implements DataTransformerInterface<string, string>
 */
class SecondsConversionTransformer implements DataTransformerInterface
{
    public function __construct(
        private \$viewFormat = \x27H\x27,
    ) {
    }

    /**
     * Converts to format.
     *
     * @param string|null \$value
     *
     * @return string
     */
    public function reverseTransform(mixed \$value): mixed
    {
        \$value = (int) \$value;

        match (\$this->viewFormat) {
            \x27i\x27     => \$value *= 60,
            \x27H\x27     => \$value *= 3600,
            \x27d\x27     => \$value *= 86400,
            \x27m\x27     => \$value *= 2_592_000,
            default => \$value,
        };

        return \$value;
    }

    /**
     * Converts to seconds.
     *
     * @param string \$value
     *
     * @return string
     */
    public function transform(mixed \$value): mixed
    {
        \$value = (int) \$value;

        match (\$this->viewFormat) {
            \x27i\x27     => \$value /= 60,
            \x27H\x27     => \$value /= 3600,
            \x27d\x27     => \$value /= 86400,
            \x27m\x27     => \$value /= 2_592_000,
            default => \$value,
        };

        return \$value;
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
        return "@bundles/CoreBundle/Form/DataTransformer/SecondsConversionTransformer.php";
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
        return new Source("", "@bundles/CoreBundle/Form/DataTransformer/SecondsConversionTransformer.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/DataTransformer/SecondsConversionTransformer.php");
    }
}
