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

/* @bundles/NotificationBundle/Form/Type/MobileNotificationSendType.php */
class __TwigTemplate_83f43c20aaafca14c62b15055b0291d4 extends Template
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

namespace Mautic\\NotificationBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<array<mixed>>
 */
class MobileNotificationSendType extends AbstractType
{
    public function __construct(
        protected RouterInterface \$router,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27notification\x27,
            MobileNotificationListType::class,
            [
                \x27label\x27      => \x27mautic.notification.send.selectnotifications\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.notification.choose.notifications\x27,
                    \x27onchange\x27 => \x27Mautic.disabledNotificationAction()\x27,
                ],
                \x27multiple\x27    => false,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.notification.choosenotification.notblank\x27]
                    ),
                ],
            ]
        );

        if (!empty(\$options[\x27update_select\x27])) {
            \$windowUrl = \$this->router->generate(\x27mautic_mobile_notification_action\x27, [
                \x27objectAction\x27 => \x27new\x27,
                \x27contentOnly\x27  => 1,
                \x27updateSelect\x27 => \$options[\x27update_select\x27],
            ]);

            \$builder->add(
                \x27newNotificationButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27   => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27 => \x27Mautic.loadNewWindow({
                            \"windowUrl\": \"\x27.\$windowUrl.\x27\"
                        })\x27,
                        \x27icon\x27 => \x27ri-add-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.notification.send.new.notification\x27,
                ]
            );

            if (array_key_exists(\x27data\x27, \$options)) {
                if (is_array(\$options[\x27data\x27]) && array_key_exists(\x27notification\x27, \$options[\x27data\x27])) {
                    \$notification = \$options[\x27data\x27][\x27notification\x27];
                }
            }

            // create button edit notification
            \$windowUrlEdit = \$this->router->generate(\x27mautic_mobile_notification_action\x27, [
                \x27objectAction\x27 => \x27edit\x27,
                \x27objectId\x27     => \x27notificationId\x27,
                \x27contentOnly\x27  => 1,
                \x27updateSelect\x27 => \$options[\x27update_select\x27],
            ]);

            \$builder->add(
                \x27editNotificationButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27    => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27  => \x27Mautic.loadNewWindow(Mautic.standardNotificationUrl({\"windowUrl\": \"\x27.\$windowUrlEdit.\x27\"}))\x27,
                        \x27disabled\x27 => !isset(\$notification),
                        \x27icon\x27     => \x27ri-edit-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.notification.send.edit.notification\x27,
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefined([\x27update_select\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27mobilenotificationsend_list\x27;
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
        return "@bundles/NotificationBundle/Form/Type/MobileNotificationSendType.php";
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
        return new Source("", "@bundles/NotificationBundle/Form/Type/MobileNotificationSendType.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Form/Type/MobileNotificationSendType.php");
    }
}
