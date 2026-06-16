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

/* @bundles/EmailBundle/Config/services.php */
class __TwigTemplate_b392725770784b1e830a1a2af06a7e55 extends Template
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

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27OptionsAccessor\x27,
        \x27MonitoredEmail/Accessor\x27,
        \x27MonitoredEmail/Organizer\x27,
        \x27MonitoredEmail/Processor\x27,
        \x27Stat/Reference.php\x27,
        \x27Helper/DTO\x27,
    ];

    \$services->load(\x27Mautic\\\\EmailBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\EmailBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->alias(Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProviderInterface::class, Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProvider::class);
    \$services->set(Mautic\\EmailBundle\\Mailer\\Transport\\TransportFactory::class)
        ->decorate(\x27mailer.transport_factory\x27);

    \$services->set(Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce::class);
    \$services->set(Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Reply::class);

    \$services->alias(\x27mautic.email.model.email\x27, Mautic\\EmailBundle\\Model\\EmailModel::class);
    \$services->alias(\x27mautic.email.model.send_email_to_user\x27, Mautic\\EmailBundle\\Model\\SendEmailToUser::class);
    \$services->alias(\x27mautic.email.model.send_email_to_contacts\x27, Mautic\\EmailBundle\\Model\\SendEmailToContact::class);
    \$services->alias(\x27mautic.email.model.transport_callback\x27, Mautic\\EmailBundle\\Model\\TransportCallback::class);
    \$services->alias(\x27mautic.email.repository.email\x27, Mautic\\EmailBundle\\Entity\\EmailRepository::class);
    \$services->alias(\x27mautic.email.repository.emailReply\x27, Mautic\\EmailBundle\\Entity\\EmailReplyRepository::class);
    \$services->alias(\x27mautic.email.repository.stat\x27, Mautic\\EmailBundle\\Entity\\StatRepository::class);
    \$services->alias(\x27mautic.helper.mailbox\x27, Mautic\\EmailBundle\\MonitoredEmail\\Mailbox::class);
    \$services->alias(\x27mautic.helper.mailer\x27, Mautic\\EmailBundle\\Helper\\MailHelper::class);
    \$services->alias(\x27mautic.message.processor.bounce\x27, Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce::class);
    \$services->alias(\x27mautic.message.processor.replier\x27, Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Reply::class);
    \$services->alias(\x27mautic.email.helper.stat\x27, Mautic\\EmailBundle\\Stat\\StatHelper::class);

    \$services->get(Mautic\\EmailBundle\\EventListener\\WebhookSubscriber::class)
        ->arg(\x27\$includeDetails\x27, \x27%mautic.webhook_email_details%\x27);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Config/services.php";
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
        return new Source("", "@bundles/EmailBundle/Config/services.php", "/var/www/html/mautic/app/bundles/EmailBundle/Config/services.php");
    }
}
