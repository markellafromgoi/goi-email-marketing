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

/* @bundles/MessengerBundle/Message/Traits/MessageRequestTrait.php */
class __TwigTemplate_b89c6734deda0b9c7bd46c5da5bd8e6a extends Template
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

namespace Mautic\\MessengerBundle\\Message\\Traits;

use Symfony\\Component\\HttpFoundation\\Request;

trait MessageRequestTrait
{
    private ?\\DateTimeInterface \$eventTime = null;

    private Request \$request;

    public function getEventTime(): ?\\DateTimeInterface
    {
        return \$this->eventTime;
    }

    public function setEventTime(?\\DateTimeInterface \$eventTime = null): self
    {
        \$this->eventTime = \$eventTime;

        return \$this;
    }

    public function getRequest(): Request
    {
        return \$this->request;
    }

    public function __serialize(): array
    {
        \$data            = get_object_vars(\$this);
        \$data[\x27request\x27] = array_filter([
            \x27attributes\x27 => \$this->request->attributes->all(),
            \x27request\x27    => \$this->request->request->all(),
            \x27query\x27      => \$this->request->query->all(),
            \x27cookies\x27    => \$this->request->cookies->all(),
            \x27files\x27      => \$this->request->files->all(),
            \x27server\x27     => \$this->request->server->all(),
        ]);

        return \$data;
    }

    /**
     * @param mixed[] \$data
     */
    public function __unserialize(array \$data): void
    {
        \$requestData     = \$data[\x27request\x27];
        \$data[\x27request\x27] = new Request(
            \$requestData[\x27query\x27] ?? [],
            \$requestData[\x27request\x27] ?? [],
            \$requestData[\x27attributes\x27] ?? [],
            \$requestData[\x27cookies\x27] ?? [],
            \$requestData[\x27files\x27] ?? [],
            \$requestData[\x27server\x27] ?? []
        );

        foreach (\$data as \$key => \$item) {
            \$this->\$key = \$item;
        }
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
        return "@bundles/MessengerBundle/Message/Traits/MessageRequestTrait.php";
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
        return new Source("", "@bundles/MessengerBundle/Message/Traits/MessageRequestTrait.php", "/var/www/html/mautic/app/bundles/MessengerBundle/Message/Traits/MessageRequestTrait.php");
    }
}
