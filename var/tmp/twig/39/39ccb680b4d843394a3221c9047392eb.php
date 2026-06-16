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

/* @bundles/LeadBundle/Event/ImportProcessEvent.php */
class __TwigTemplate_cc0c86b773f5d21e2c74184b878f79c2 extends Template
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

namespace Mautic\\LeadBundle\\Event;

use Mautic\\CoreBundle\\Event\\CommonEvent;
use Mautic\\LeadBundle\\Entity\\Import;
use Mautic\\LeadBundle\\Entity\\LeadEventLog;

final class ImportProcessEvent extends CommonEvent
{
    private ?bool \$wasMerged = null;

    /**
     * @var array<string>
     */
    private array \$warnings = [];

    public function __construct(
        public Import \$import,
        public LeadEventLog \$eventLog,
        public array \$rowData,
    ) {
    }

    public function setWasMerged(bool \$wasMerged): void
    {
        \$this->wasMerged = \$wasMerged;
    }

    /**
     * @throws \\UnexpectedValueException
     */
    public function wasMerged(): bool
    {
        if (null === \$this->wasMerged) {
            throw new \\UnexpectedValueException(\"Import failed as {\$this->import->getObject()} object is missing import handler.\");
        }

        return \$this->wasMerged;
    }

    public function importIsForObject(string \$object): bool
    {
        return \$this->import->getObject() === \$object;
    }

    /**
     * @return array<string>
     */
    public function getWarnings(): array
    {
        return \$this->warnings;
    }

    public function addWarning(string \$warning): void
    {
        \$this->warnings[] = \$warning;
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
        return "@bundles/LeadBundle/Event/ImportProcessEvent.php";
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
        return new Source("", "@bundles/LeadBundle/Event/ImportProcessEvent.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/ImportProcessEvent.php");
    }
}
