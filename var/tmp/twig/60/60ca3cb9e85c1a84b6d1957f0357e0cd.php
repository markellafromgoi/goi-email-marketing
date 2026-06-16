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

/* @bundles/LeadBundle/Event/LeadEvent.php */
class __TwigTemplate_b672b065dbb7778e50c602356965481d extends Template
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
use Mautic\\LeadBundle\\Entity\\Lead;

final class LeadEvent extends CommonEvent
{
    protected bool \$alreadyProcessedInBatch = false;

    public function __construct(
        Lead \$lead,
        bool \$isNew = false,
    ) {
        \$this->entity = \$lead;
        \$this->isNew  = \$isNew;
    }

    public function getLead(): Lead
    {
        return \$this->entity;
    }

    public function setLead(Lead \$lead): void
    {
        \$this->entity = \$lead;
    }

    public function isAlreadyProcessedInBatch(): bool
    {
        return \$this->alreadyProcessedInBatch;
    }

    public function setAlreadyProcessedInBatch(bool \$alreadyProcessedInBatch): void
    {
        \$this->alreadyProcessedInBatch = \$alreadyProcessedInBatch;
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
        return "@bundles/LeadBundle/Event/LeadEvent.php";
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
        return new Source("", "@bundles/LeadBundle/Event/LeadEvent.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/LeadEvent.php");
    }
}
