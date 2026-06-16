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

/* @bundles/MessengerBundle/Config/config.php */
class __TwigTemplate_dc15396074eb8c35d9245b6d5b05cced extends Template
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

return [
    \x27parameters\x27 => [
        \x27messenger_dsn_email\x27                  => \x27sync://\x27, // sync means no queue
        \x27messenger_dsn_hit\x27                    => \x27sync://\x27, // sync means no queue
        \x27messenger_dsn_failed\x27                 => null, // failed transport is optional
        \x27messenger_retry_strategy_max_retries\x27 => 3, // Maximum number of retries for a failed send
        \x27messenger_retry_strategy_delay\x27       => 1000, // Delay in milliseconds between retries
        \x27messenger_retry_strategy_multiplier\x27  => 2.0, // Delay multiplier between retries  e.g. 1 second delay, 2 seconds, 4 seconds
        \x27messenger_retry_strategy_max_delay\x27   => 0, // maximum delay in milliseconds between retries
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/MessengerBundle/Config/config.php";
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
        return new Source("", "@bundles/MessengerBundle/Config/config.php", "/var/www/html/mautic/app/bundles/MessengerBundle/Config/config.php");
    }
}
