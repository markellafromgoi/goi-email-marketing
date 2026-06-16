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

/* @bundles/UserBundle/Form/Type/UserType.php */
class __TwigTemplate_f4c83a2391798f526c1377d311ad74a2 extends Template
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

namespace Mautic\\UserBundle\\Form\\Type;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\ORM\\EntityRepository;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\UserBundle\\Entity\\Role;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Bridge\\Doctrine\\Form\\Type\\EntityType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\EmailType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\RepeatedType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TimezoneType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<User>
 */
class UserType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
        private UserModel \$model,
        private LanguageHelper \$languageHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27signature\x27 => \x27html\x27, \x27email\x27 => \x27email\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27user.user\x27, \$options));

        \$builder->add(
            \x27username\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.username\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27preaddon\x27     => \x27ri-user-6-fill\x27,
                    \x27autocomplete\x27 => \x27off\x27,
                ],
            ]
        );

        \$builder->add(
            \x27firstName\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.firstname\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27lastName\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.lastname\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$positions = \$this->model->getLookupResults(\x27position\x27, null, 0);
        \$builder->add(
            \x27position\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.position\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-options\x27 => json_encode(\$positions),
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27email\x27,
            EmailType::class,
            [
                \x27label\x27      => \x27mautic.core.type.email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                ],
            ]
        );

        \$existing    = (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27]->getId());
        \$placeholder = (\$existing) ?
            \$this->translator->trans(\x27mautic.user.user.form.passwordplaceholder\x27) : \x27\x27;
        \$required = (\$existing) ? false : true;
        \$builder->add(
            \x27plainPassword\x27,
            RepeatedType::class,
            [
                \x27first_name\x27    => \x27password\x27,
                \x27first_options\x27 => [
                    \x27label\x27      => \x27mautic.core.password\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27placeholder\x27  => \$placeholder,
                        \x27tooltip\x27      => \x27mautic.user.user.form.help.passwordrequirements\x27,
                        \x27preaddon\x27     => \x27ri-lock-fill\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27required\x27       => \$required,
                    \x27error_bubbling\x27 => false,
                ],
                \x27second_name\x27    => \x27confirm\x27,
                \x27second_options\x27 => [
                    \x27label\x27      => \x27mautic.user.user.form.passwordconfirm\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27placeholder\x27  => \$placeholder,
                        \x27tooltip\x27      => \x27mautic.user.user.form.help.passwordrequirements\x27,
                        \x27preaddon\x27     => \x27ri-lock-fill\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27required\x27       => \$required,
                    \x27error_bubbling\x27 => false,
                ],
                \x27type\x27            => PasswordType::class,
                \x27invalid_message\x27 => \x27mautic.user.user.password.mismatch\x27,
                \x27required\x27        => \$required,
                \x27error_bubbling\x27  => false,
            ]
        );

        \$builder->add(
            \x27timezone\x27,
            TimezoneType::class,
            [
                \x27label\x27      => \x27mautic.core.timezone\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27multiple\x27    => false,
                \x27placeholder\x27 => \x27mautic.user.user.form.defaulttimezone\x27,
            ]
        );

        \$builder->add(
            \x27locale\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$this->getSupportedLanguageChoices(),
                \x27label\x27             => \x27mautic.core.language\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27multiple\x27    => false,
                \x27placeholder\x27 => \x27mautic.user.user.form.defaultlocale\x27,
            ]
        );

        \$builder->add(
            \x27preferences\x27,
            UserPreferencesType::class,
            [
                \x27label\x27      => false,
            ]
        );

        \$defaultSignature = \x27\x27;
        if (isset(\$options[\x27data\x27]) && null === \$options[\x27data\x27]->getSignature()) {
            \$defaultSignature = \$this->translator->trans(\x27mautic.email.default.signature\x27, [\x27%from_name%\x27 => \x27|FROM_NAME|\x27]);
        } elseif (isset(\$options[\x27data\x27])) {
            \$defaultSignature = \$options[\x27data\x27]->getSignature();
        }

        \$builder->add(
            \x27signature\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.token.signature\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27data\x27 => \$defaultSignature,
                \x27help\x27 => \x27mautic.user.config.signature.helper\x27,
            ]
        );

        if (empty(\$options[\x27in_profile\x27])) {
            \$builder->add(
                \$builder->create(
                    \x27role\x27,
                    EntityType::class,
                    [
                        \x27label\x27      => \x27mautic.user.role\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27 => \x27form-control\x27,
                        ],
                        \x27class\x27         => Role::class,
                        \x27choice_label\x27  => \x27name\x27,
                        \x27query_builder\x27 => fn (EntityRepository \$er) => \$er->createQueryBuilder(\x27r\x27)
                            ->where(\x27r.isPublished = true\x27)
                            ->orderBy(\x27r.name\x27, Order::Ascending->value),
                    ]
                )
            );

            \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class);

            \$builder->add(\x27buttons\x27, FormButtonsType::class);
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27save_text\x27  => \x27mautic.core.form.apply\x27,
                    \x27apply_text\x27 => false,
                ]
            );
        }

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27        => User::class,
                \x27validation_groups\x27 => [
                    User::class,
                    \x27determineValidationGroups\x27,
                ],
                \x27ignore_formexit\x27 => false,
                \x27in_profile\x27      => false,
            ]
        );
    }

    private function getSupportedLanguageChoices(): array
    {
        // Get the list of available languages
        \$languages = \$this->languageHelper->fetchLanguages(false, false);
        \$choices   = [];

        foreach (\$languages as \$code => \$langData) {
            \$choices[\$langData[\x27name\x27]] = \$code;
        }
        \$choices = array_merge(\$choices, array_flip(\$this->languageHelper->getSupportedLanguages()));

        // Alpha sort the languages by name
        ksort(\$choices);

        return \$choices;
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
        return "@bundles/UserBundle/Form/Type/UserType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/UserType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/UserType.php");
    }
}
