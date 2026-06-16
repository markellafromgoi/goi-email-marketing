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

/* @bundles/EmailBundle/Form/Type/EmailSendType.php */
class __TwigTemplate_1adf18aafdbed6506ab561717dc84c67 extends Template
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

use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class EmailSendType extends AbstractType
{
    public function __construct(
        private RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27email\x27,
            EmailListType::class,
            [
                \x27label\x27      => \x27mautic.email.send.selectemails\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.choose.emails_descr\x27,
                    \x27onchange\x27 => \x27Mautic.disabledEmailAction(window, this)\x27,
                ],
                \x27multiple\x27    => false,
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.email.chooseemail.notblank\x27]
                    ),
                ],
            ]
        );

        if (!empty(\$options[\x27with_email_types\x27])) {
            \$builder->add(
                \x27email_type\x27,
                ButtonGroupType::class,
                [
                    \x27choices\x27 => [
                        \x27mautic.email.send.emailtype.transactional\x27 => MailHelper::EMAIL_TYPE_TRANSACTIONAL,
                        \x27mautic.email.send.emailtype.marketing\x27     => MailHelper::EMAIL_TYPE_MARKETING,
                    ],
                    \x27label\x27      => \x27mautic.email.send.emailtype\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control email-type\x27,
                        \x27tooltip\x27 => \x27mautic.email.send.emailtype.tooltip\x27,
                    ],
                    \x27data\x27 => (!isset(\$options[\x27data\x27][\x27email_type\x27])) ? MailHelper::EMAIL_TYPE_MARKETING : \$options[\x27data\x27][\x27email_type\x27],
                ]
            );
        }

        if (!empty(\$options[\x27update_select\x27])) {
            \$windowUrl = \$this->router->generate(
                \x27mautic_email_action\x27,
                [
                    \x27objectAction\x27 => \x27new\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27newEmailButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27   => \x27btn btn-tertiary btn-sm btn-nospin mr-xs\x27,
                        \x27onclick\x27 => \x27Mautic.loadNewWindow({
                            \"windowUrl\": \"\x27.\$windowUrl.\x27\"
                        })\x27,
                        \x27icon\x27 => \x27ri-add-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.email.send.new.email\x27,
                ]
            );

            // create button edit email
            \$windowUrlEdit = \$this->router->generate(
                \x27mautic_email_action\x27,
                [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \x27emailId\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27editEmailButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27    => \x27btn btn-tertiary btn-sm btn-nospin mr-xs\x27,
                        \x27onclick\x27  => \x27Mautic.loadNewWindow(Mautic.standardEmailUrl({\"windowUrl\": \"\x27.\$windowUrlEdit.\x27\",\"origin\":\"#\x27.\$options[\x27update_select\x27].\x27\"}))\x27,
                        \x27disabled\x27 => !isset(\$options[\x27data\x27][\x27email\x27]) && !isset(\$options[\x27attr\x27][\x27email\x27]),
                        \x27icon\x27     => \x27ri-edit-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.email.send.edit.email\x27,
                ]
            );

            // create button preview email
            \$windowUrlPreview = \$this->router->generate(\x27mautic_email_preview\x27, [\x27objectId\x27 => \x27emailId\x27]);

            \$builder->add(
                \x27previewEmailButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27    => \x27btn btn-tertiary btn-sm btn-nospin mr-xs\x27,
                        \x27onclick\x27  => \x27Mautic.loadNewWindow(Mautic.standardEmailUrl({\"windowUrl\": \"\x27.\$windowUrlPreview.\x27\",\"origin\":\"#\x27.\$options[\x27update_select\x27].\x27\"}))\x27,
                        \x27disabled\x27 => !isset(\$options[\x27data\x27][\x27email\x27]) && !isset(\$options[\x27attr\x27][\x27email\x27]),
                        \x27icon\x27     => \x27ri-external-link-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.email.send.preview.email\x27,
                ]
            );
            if (!empty(\$options[\x27with_email_types\x27])) {
                \$data = (!isset(\$options[\x27data\x27][\x27priority\x27])) ? 2 : (int) \$options[\x27data\x27][\x27priority\x27];
                \$builder->add(
                    \x27priority\x27,
                    ChoiceType::class,
                    [
                        \x27choices\x27 => [
                            \x27mautic.channel.message.send.priority.normal\x27 => MessageQueue::PRIORITY_NORMAL,
                            \x27mautic.channel.message.send.priority.high\x27   => MessageQueue::PRIORITY_HIGH,
                        ],
                        \x27label\x27    => \x27mautic.channel.message.send.priority\x27,
                        \x27required\x27 => false,
                        \x27attr\x27     => [
                            \x27class\x27        => \x27form-control\x27,
                            \x27tooltip\x27      => \x27mautic.channel.message.send.priority.tooltip\x27,
                            \x27data-show-on\x27 => \x27{\"campaignevent_properties_email_type_1\":\"checked\"}\x27,
                        ],
                        \x27data\x27        => \$data,
                        \x27placeholder\x27 => false,
                    ]
                );

                \$data = (!isset(\$options[\x27data\x27][\x27attempts\x27])) ? 3 : (int) \$options[\x27data\x27][\x27attempts\x27];
                \$builder->add(
                    \x27attempts\x27,
                    NumberType::class,
                    [
                        \x27label\x27 => \x27mautic.channel.message.send.attempts\x27,
                        \x27attr\x27  => [
                            \x27class\x27        => \x27form-control\x27,
                            \x27tooltip\x27      => \x27mautic.channel.message.send.attempts.tooltip\x27,
                            \x27data-show-on\x27 => \x27{\"campaignevent_properties_email_type_1\":\"checked\"}\x27,
                        ],
                        \x27data\x27       => \$data,
                        \x27empty_data\x27 => 0,
                        \x27required\x27   => false,
                    ]
                );
            }
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27with_email_types\x27 => false,
            ]
        );

        \$resolver->setDefined([\x27update_select\x27, \x27with_email_types\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27emailsend_list\x27;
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
        return "@bundles/EmailBundle/Form/Type/EmailSendType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailSendType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailSendType.php");
    }
}
