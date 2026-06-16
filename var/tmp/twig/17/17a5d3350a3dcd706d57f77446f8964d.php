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

/* @bundles/EmailBundle/Form/Type/ConfigMonitoredMailboxesType.php */
class __TwigTemplate_dbec4d20bd592b7d4d59967a4478fc25 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\StandAloneButtonType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\MonitoredEmail\\Mailbox;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\Email;

/**
 * @extends AbstractType<mixed>
 */
class ConfigMonitoredMailboxesType extends AbstractType
{
    public function __construct(
        private Mailbox \$imapHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$monitoredShowOn = (\x27general\x27 == \$options[\x27mailbox\x27]) ? \x27{}\x27
            : \x27{\"config_emailconfig_monitored_email_\x27.\$options[\x27mailbox\x27].\x27_override_settings_1\": \"checked\"}\x27;

        \$builder->add(
            \x27address\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.config.monitored_email_address\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.email.config.monitored_email_address.tooltip\x27,
                    \x27data-show-on\x27 => \$monitoredShowOn,
                ],
                \x27constraints\x27 => [
                    new Email(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                        ]
                    ),
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27host\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.config.monitored_email_host\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.email.config.monitored_email_host.tooltip\x27,
                    \x27data-show-on\x27 => \$monitoredShowOn,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27port\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.config.monitored_email_port\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.email.config.monitored_email_port.tooltip\x27,
                    \x27data-show-on\x27 => \$monitoredShowOn,
                ],
                \x27required\x27 => false,
                \x27data\x27     => (array_key_exists(\x27port\x27, \$options[\x27data\x27]))
                    ? \$options[\x27data\x27][\x27port\x27] : 993,
            ]
        );

        if (extension_loaded(\x27openssl\x27)) {
            \$builder->add(
                \x27encryption\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => [
                        \x27mautic.email.config.mailer_encryption.ssl\x27                     => \x27/ssl\x27,
                        \x27mautic.email.config.monitored_email_encryption.ssl_novalidate\x27 => \x27/ssl/novalidate-cert\x27,
                        \x27mautic.email.config.mailer_encryption.tls\x27                     => \x27/tls\x27,
                        \x27mautic.email.config.monitored_email_encryption.tls_novalidate\x27 => \x27/tls/novalidate-cert\x27,
                    ],
                    \x27label\x27    => \x27mautic.email.config.monitored_email_encryption\x27,
                    \x27required\x27 => false,
                    \x27attr\x27     => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27data-show-on\x27 => \$monitoredShowOn,
                        \x27tooltip\x27      => \x27mautic.email.config.monitored_email_encryption.tooltip\x27,
                    ],
                    \x27placeholder\x27 => \x27mautic.email.config.mailer_encryption.none\x27,
                    \x27data\x27        => \$options[\x27data\x27][\x27encryption\x27] ?? \x27/ssl\x27,
                ]
            );
        }

        \$builder->add(
            \x27user\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.config.monitored_email_user\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.email.config.monitored_email_user.tooltip\x27,
                    \x27autocomplete\x27 => \x27off\x27,
                    \x27data-show-on\x27 => \$monitoredShowOn,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27password\x27,
            PasswordType::class,
            [
                \x27label\x27      => \x27mautic.email.config.monitored_email_password\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27placeholder\x27  => \x27mautic.user.user.form.passwordplaceholder\x27,
                    \x27preaddon\x27     => \x27ri-lock-fill\x27,
                    \x27tooltip\x27      => \x27mautic.email.config.monitored_email_password.tooltip\x27,
                    \x27autocomplete\x27 => \x27off\x27,
                    \x27data-show-on\x27 => \$monitoredShowOn,
                ],
                \x27required\x27 => false,
            ]
        );

        if (\x27general\x27 != \$options[\x27mailbox\x27]) {
            \$builder->add(
                \x27override_settings\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27      => \x27mautic.email.config.monitored_email_override_settings\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27data\x27       => (array_key_exists(\x27override_settings\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27override_settings\x27])) ? true : false,
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.email.config.monitored_email_override_settings.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$settings = (empty(\$options[\x27data\x27][\x27override_settings\x27])) ? \$options[\x27general_settings\x27] : \$options[\x27data\x27];

            \$this->imapHelper->setMailboxSettings(\$settings);

            // Check for IMAP connection and get a folder list
            \$choices = [
                \x27INBOX\x27 => \x27INBOX\x27,
                \x27Trash\x27 => \x27Trash\x27,
            ];

            if (\$this->imapHelper->isConfigured()) {
                try {
                    \$folders = \$this->imapHelper->getListingFolders();
                    \$choices = array_combine(\$folders, \$folders);
                } catch (\\Exception) {
                    // If the connection failed - add back the selected folder just in case it\x27s a temporary connection issue
                    if (!empty(\$options[\x27data\x27][\x27folder\x27])) {
                        \$choices[\$options[\x27data\x27][\x27folder\x27]] = \$options[\x27data\x27][\x27folder\x27];
                    }
                }
            }

            \$builder->add(
                \x27folder\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$choices,
                    \x27label\x27             => \x27mautic.email.config.monitored_email_folder\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27              => array_merge(
                        [
                            \x27class\x27             => \x27form-control\x27,
                            \x27tooltip\x27           => \x27mautic.email.config.monitored_email_folder.tooltip\x27,
                            \x27data-imap-folders\x27 => \$options[\x27mailbox\x27],
                        ]
                    ),
                    \x27data\x27 => (array_key_exists(\x27folder\x27, \$options[\x27data\x27]))
                        ? \$options[\x27data\x27][\x27folder\x27] : \$options[\x27default_folder\x27],
                    \x27required\x27 => false,
                ]
            );
        }

        \$builder->add(
            \x27test_connection_button\x27,
            StandAloneButtonType::class,
            [
                \x27label\x27    => \x27mautic.email.config.monitored_email.test_connection\x27,
                \x27required\x27 => false,
                \x27attr\x27     => [
                    \x27class\x27   => \x27btn btn-tertiary btn-sm\x27,
                    \x27onclick\x27 => \x27Mautic.testMonitoredEmailServerConnection(\\\x27\x27.\$options[\x27mailbox\x27].\x27\\\x27)\x27,
                ],
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27mailbox\x27, \x27default_folder\x27, \x27general_settings\x27]);
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27mailbox\x27] = \$options[\x27mailbox\x27];
    }

    public function getBlockPrefix(): string
    {
        return \x27monitored_mailboxes\x27;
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
        return "@bundles/EmailBundle/Form/Type/ConfigMonitoredMailboxesType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/ConfigMonitoredMailboxesType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/ConfigMonitoredMailboxesType.php");
    }
}
