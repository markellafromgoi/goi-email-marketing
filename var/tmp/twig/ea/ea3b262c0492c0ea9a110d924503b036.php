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

/* @bundles/PluginBundle/Event/PluginIsPublishedEvent.php */
class __TwigTemplate_4293d3f3f7db6cf90b2b0b233a320ba4 extends Template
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

namespace Mautic\\PluginBundle\\Event;

class PluginIsPublishedEvent extends \\Symfony\\Contracts\\EventDispatcher\\Event
{
    private string \$message  = \x27\x27;
    private bool \$canPublish = true;

    public function __construct(private int \$value, private string \$integrationName)
    {
    }

    public function getValue(): int
    {
        return \$this->value;
    }

    public function getMessage(): string
    {
        return \$this->message;
    }

    public function setMessage(string \$message): void
    {
        \$this->message = \$message;
    }

    public function isCanPublish(): bool
    {
        return \$this->canPublish;
    }

    public function setCanPublish(bool \$canPublish): void
    {
        \$this->canPublish = \$canPublish;
    }

    public function getIntegrationName(): string
    {
        return \$this->integrationName;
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
        return "@bundles/PluginBundle/Event/PluginIsPublishedEvent.php";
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
        return new Source("", "@bundles/PluginBundle/Event/PluginIsPublishedEvent.php", "/var/www/html/mautic/app/bundles/PluginBundle/Event/PluginIsPublishedEvent.php");
    }
}
