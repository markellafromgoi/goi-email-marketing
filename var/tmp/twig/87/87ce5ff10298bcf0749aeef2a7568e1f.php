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

/* @bundles/CoreBundle/ProcessSignal/ProcessSignalState.php */
class __TwigTemplate_79f3932f94bc438c325ba31d6166f8a2 extends Template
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

namespace Mautic\\CoreBundle\\ProcessSignal;

use Mautic\\CoreBundle\\ProcessSignal\\Exception\\InvalidStateException;

class ProcessSignalState implements \\Stringable
{
    private const START_TAG = \x27<<<StartOfState>>>\x27;
    private const END_TAG   = \x27<<<EndOfState>>>\x27;

    /**
     * @param mixed[] \$data
     */
    public function __construct(private array \$data)
    {
    }

    /**
     * @throws InvalidStateException
     */
    public static function fromString(string \$string): self
    {
        preg_match(\x27/\x27.self::START_TAG.\x27(.+?)\x27.self::END_TAG.\x27/\x27, \$string, \$matches);

        if (empty(\$matches[1])) {
            throw new InvalidStateException(\$string);
        }

        try {
            \$data = json_decode(\$matches[1], true, 512, JSON_THROW_ON_ERROR);
        } catch (\\JsonException \$e) {
            throw new InvalidStateException(\$string, \$e);
        }

        return new self(\$data);
    }

    public function __toString(): string
    {
        return sprintf(self::START_TAG.\x27%s\x27.self::END_TAG, json_encode(\$this->data));
    }

    /**
     * @return mixed[]
     */
    public function getData(): array
    {
        return \$this->data;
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
        return "@bundles/CoreBundle/ProcessSignal/ProcessSignalState.php";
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
        return new Source("", "@bundles/CoreBundle/ProcessSignal/ProcessSignalState.php", "/var/www/html/mautic/app/bundles/CoreBundle/ProcessSignal/ProcessSignalState.php");
    }
}
