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

/* @bundles/NotificationBundle/Form/Type/NotificationConfigType.php */
class __TwigTemplate_f297b69ce061bfd66919fb061fd1e68e extends Template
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

namespace Mautic\\NotificationBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\Validator\\MultipleEmailsValid;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<array<mixed>>
 */
class NotificationConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27campaign_send_notification_to_author\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.notification.form.config.send_notification_to_author\x27,
                \x27attr\x27  => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.notification.form.config.send_notification_to_author.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.resetEmailsToNotification(this)\x27,
                ],
                \x27required\x27 => true,
            ]
        );
        \$builder->add(
            \x27campaign_notification_email_addresses\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.config.notification_email_addresses\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control notification_email_addresses\x27,
                    \x27tooltip\x27      => \x27mautic.notification.form.config.notification_email_addresses.tooltip\x27,
                    \x27data-show-on\x27 => \x27{\"config_notification_config_campaign_send_notification_to_author_0\":\"checked\"}\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank([\x27groups\x27 => [\x27campaign_email_list\x27]]),
                    new MultipleEmailsValid(),
                ],
            ]
        );

        \$builder->add(
            \x27webhook_send_notification_to_author\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.notification.form.config.send_notification_to_author\x27,
                \x27attr\x27  => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.notification.form.config.send_notification_to_author.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.resetEmailsToNotification(this)\x27,
                ],
                \x27required\x27 => true,
            ]
        );
        \$builder->add(
            \x27webhook_notification_email_addresses\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.config.notification_email_addresses\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control notification_email_addresses\x27,
                    \x27tooltip\x27      => \x27mautic.notification.form.config.notification_email_addresses.tooltip\x27,
                    \x27data-show-on\x27 => \x27{\"config_notification_config_webhook_send_notification_to_author_0\":\"checked\"}\x27,
                ],
                \x27constraints\x27 => [
                    new MultipleEmailsValid(),
                    new NotBlank([\x27groups\x27 => [\x27webhook_email_list\x27]]),
                ],
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27validation_groups\x27 => function (FormInterface \$form): array {
                \$data   = \$form->getData();
                \$groups = [\x27Default\x27];
                if (!\$data[\x27webhook_send_notification_to_author\x27]) {
                    \$groups[] = \x27webhook_email_list\x27;
                }
                if (!\$data[\x27campaign_send_notification_to_author\x27]) {
                    \$groups[] = \x27campaign_email_list\x27;
                }

                return \$groups;
            },
        ]);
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
        return "@bundles/NotificationBundle/Form/Type/NotificationConfigType.php";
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
        return new Source("", "@bundles/NotificationBundle/Form/Type/NotificationConfigType.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Form/Type/NotificationConfigType.php");
    }
}
