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

/* @bundles/NotificationBundle/Form/Type/MobileNotificationType.php */
class __TwigTemplate_1e8e6f33ab6a978afc878b053f2c2169 extends Template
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

use Doctrine\\ORM\\EntityManager;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\Form\\Type\\EmailUtmTagsType;
use Mautic\\NotificationBundle\\Entity\\Notification;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Notification>
 */
class MobileNotificationType extends AbstractType
{
    public function __construct(private readonly EntityManager \$entityManager)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27content\x27 => \x27html\x27, \x27customHtml\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27notification.notification\x27, \$options));

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.internal.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.internal.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27heading\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.mobile.heading\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27message\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                    \x27rows\x27  => 6,
                ],
            ]
        );

        \$builder->add(
            \x27url\x27,
            UrlType::class,
            [
                \x27label\x27      => \x27mautic.notification.form.mobile.url\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.notification.form.mobile.url.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27utmTags\x27,
            EmailUtmTagsType::class,
            [
                \x27label\x27      => \x27mautic.email.utm_tags\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.utm_tags.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class);
        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        // add category
        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27notification\x27,
            ]
        );

        \$builder->add(
            \x27language\x27,
            LocaleType::class,
            [
                \x27label\x27      => \x27mautic.core.language\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$transformer = new IdToEntityModelTransformer(\$this->entityManager, Notification::class);
        \$builder->add(
            \$builder->create(
                \x27translationParent\x27,
                HiddenType::class
            )->addModelTransformer(\$transformer)
        );

        \$builder->add(
            \x27translationParentSelector\x27, // This is a non-mapped field
            MobileNotificationListType::class,
            [
                \x27label\x27      => \x27mautic.core.form.translation_parent\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.form.translation_parent.help\x27,
                ],
                \x27required\x27       => false,
                \x27multiple\x27       => false,
                \x27placeholder\x27    => \x27mautic.core.form.translation_parent.empty\x27,
                \x27top_level\x27      => \x27translation\x27,
                \x27ignore_ids\x27     => [(int) \$options[\x27data\x27]->getId()],
                \x27mapped\x27         => false,
                \x27data\x27           => (\$options[\x27data\x27]->getTranslationParent()) ? \$options[\x27data\x27]->getTranslationParent()->getId() : null,
            ]
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) {
                \$data = \$event->getData();
                if (isset(\$data[\x27translationParentSelector\x27])) {
                    \$data[\x27translationParent\x27] = \$data[\x27translationParentSelector\x27];
                }
                \$event->setData(\$data);
            }
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27update_select\x27])) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27apply_text\x27 => false,
                ]
            );
            \$builder->add(
                \x27updateSelect\x27,
                HiddenType::class,
                [
                    \x27data\x27   => \$options[\x27update_select\x27],
                    \x27mapped\x27 => false,
                ]
            );
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class
            );
        }

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        \$builder->add(
            \x27mobile\x27,
            HiddenType::class,
            [
                \x27data\x27 => 1,
            ]
        );

        \$builder->add(
            \x27mobileSettings\x27,
            MobileNotificationDetailsType::class
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Notification::class,
            ]
        );

        \$resolver->setDefined([\x27update_select\x27]);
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
        return "@bundles/NotificationBundle/Form/Type/MobileNotificationType.php";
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
        return new Source("", "@bundles/NotificationBundle/Form/Type/MobileNotificationType.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Form/Type/MobileNotificationType.php");
    }
}
