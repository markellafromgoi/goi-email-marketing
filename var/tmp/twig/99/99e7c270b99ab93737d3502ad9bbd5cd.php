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

/* @bundles/EmailBundle/Form/Type/ConfigMonitoredEmailType.php */
class __TwigTemplate_d0de8d5e052045e76ac11cd978b8084a extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\MonitoredEmailEvent;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigMonitoredEmailType extends AbstractType
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (function_exists(\x27imap_open\x27)) {
            \$data  = \$options[\x27data\x27];
            \$event = new MonitoredEmailEvent(\$builder, \$data);

            // Default email bundles
            \$event->addFolder(\x27general\x27, \x27\x27, \x27mautic.email.config.monitored_email.general\x27);

            \$this->dispatcher->dispatch(\$event, EmailEvents::MONITORED_EMAIL_CONFIG);

            \$folderSettings = \$event->getFolders();
            foreach (\$folderSettings as \$key => \$settings) {
                \$folderData = (array_key_exists(\$key, \$data)) ? \$data[\$key] : [];
                \$builder->add(
                    \$key,
                    ConfigMonitoredMailboxesType::class,
                    [
                        \x27label\x27            => \$settings[\x27label\x27],
                        \x27mailbox\x27          => \$key,
                        \x27default_folder\x27   => \$settings[\x27default\x27],
                        \x27data\x27             => \$folderData,
                        \x27required\x27         => false,
                        \x27general_settings\x27 => (array_key_exists(\x27general\x27, \$data)) ? \$data[\x27general\x27] : [],
                    ]
                );
            }
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27monitored_email\x27;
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
        return "@bundles/EmailBundle/Form/Type/ConfigMonitoredEmailType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/ConfigMonitoredEmailType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/ConfigMonitoredEmailType.php");
    }
}
