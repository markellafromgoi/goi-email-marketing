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

/* @bundles/FormBundle/Form/Type/FormType.php */
class __TwigTemplate_7c17c9b3463016e274e17f538ad4f058 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\ThemeListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Form>
 */
class FormType extends AbstractType
{
    public function __construct(
        private CorePermissions \$security,
        private LanguageHelper \$langHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27form.form\x27, \$options));

        // details
        \$builder->add(\x27name\x27, TextType::class, [
            \x27label\x27      => \x27mautic.core.name\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
        ]);

        \$builder->add(
            \x27language\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$this->langHelper->getLanguageChoices(),
                \x27label\x27             => \x27mautic.core.config.form.locale\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.form.form.locale.tooltip\x27,
                ],
                \x27placeholder\x27       => \x27\x27,
            ]
        );

        \$builder->add(\x27formAttributes\x27, TextType::class, [
            \x27label\x27      => \x27mautic.form.field.form.form_attr\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.form.field.form.form_attr.tooltip\x27,
            ],
            \x27required\x27   => false,
        ]);

        \$builder->add(\x27description\x27, TextareaType::class, [
            \x27label\x27      => \x27mautic.core.description\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
            \x27required\x27   => false,
        ]);

        // add category
        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27form\x27,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(\x27template\x27, ThemeListType::class, [
            \x27include_code_mode\x27 => false,
            \x27feature\x27           => \x27form\x27,
            \x27placeholder\x27       => \x27 \x27,
            \x27attr\x27              => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.form.form.template.help\x27,
            ],
        ]);

        if (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27]->getId()) {
            \$readonly = !\$this->security->hasEntityAccess(
                \x27form:forms:publishown\x27,
                \x27form:forms:publishother\x27,
                \$options[\x27data\x27]->getCreatedBy()
            );

            \$data = \$options[\x27data\x27]->isPublished(false);
        } elseif (!\$this->security->isGranted(\x27form:forms:publishown\x27)) {
            \$readonly = true;
            \$data     = false;
        } else {
            \$readonly = false;
            \$data     = true;
        }

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.core.form.available\x27,
            \x27data\x27  => \$data,
            \x27attr\x27  => [
                \x27readonly\x27 => \$readonly,
            ],
        ]);

        \$builder->add(\x27inKioskMode\x27, YesNoButtonGroupType::class, [
            \x27label\x27     => \x27mautic.form.form.kioskmode\x27,
            \x27attr\x27      => [
                \x27tooltip\x27 => \x27mautic.form.form.kioskmode.tooltip\x27,
            ],
            \x27yes_label\x27 => \x27mautic.form.form.kioskmode.yes\x27,
            \x27no_label\x27  => \x27mautic.form.form.kioskmode.no\x27,
        ]);

        \$builder->add(
            \x27noIndex\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.form.no_index\x27,
                \x27data\x27  => \$options[\x27data\x27]->getNoIndex(),
            ]
        );

        \$builder->add(
            \x27progressiveProfilingLimit\x27,
            TextType::class,
            [
                \x27label\x27 => \x27mautic.form.form.progressive_profiling_limit.max_fields\x27,
                \x27attr\x27  => [
                    \x27style\x27       => \x27width:100px;\x27,
                    \x27class\x27       => \x27form-control\x27,
                    \x27tooltip\x27     => \x27mautic.form.form.progressive_profiling_limit.max_fields.tooltip\x27,
                    \x27placeholder\x27 => \x27mautic.form.form.progressive_profiling_limit_unlimited\x27,
                ],
                \x27data\x27  => \$options[\x27data\x27]->getProgressiveProfilingLimit() ?: \x27\x27,
            ]
        );

        // Render style for new form by default
        if (null === \$options[\x27data\x27]->getId()) {
            \$options[\x27data\x27]->setRenderStyle(true);
        }

        \$builder->add(\x27renderStyle\x27, YesNoButtonGroupType::class, [
            \x27label\x27      => \x27mautic.form.form.renderstyle\x27,
            \x27data\x27       => \$options[\x27data\x27]->getRenderStyle() ?? true,
            \x27attr\x27       => [
                \x27tooltip\x27 => \x27mautic.form.form.renderstyle.tooltip\x27,
            ],
        ]);

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(\x27postAction\x27, ChoiceType::class, [
            \x27choices\x27 => [
                \x27mautic.form.form.postaction.message\x27  => \x27message\x27,
                \x27mautic.form.form.postaction.redirect\x27 => \x27redirect\x27,
                \x27mautic.form.form.postaction.return\x27   => \x27return\x27,
                \x27mautic.form.form.postaction.hideform\x27 => \x27hideform\x27,
            ],
            \x27label\x27             => \x27mautic.form.form.postaction\x27,
            \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27              => [
                \x27class\x27    => \x27form-control\x27,
                \x27onchange\x27 => \x27Mautic.onPostSubmitActionChange(this.value);\x27,
            ],
            \x27required\x27    => false,
            \x27placeholder\x27 => false,
        ]);

        \$postAction = (isset(\$options[\x27data\x27])) ? \$options[\x27data\x27]->getPostAction() : \x27\x27;
        \$required   = (in_array(\$postAction, [\x27redirect\x27, \x27message\x27, \x27hideform\x27])) ? true : false;
        \$builder->add(\x27postActionProperty\x27, TextType::class, [
            \x27label\x27      => \x27mautic.form.form.postactionproperty\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27         => \x27form-control\x27,
                \x27tooltip\x27       => \x27mautic.form.form.postactionproperty.tooltip\x27,
                \x27data-hide-on\x27  => \x27{\"mauticform_postAction\":\"return\"}\x27,
            ],
            \x27required\x27   => \$required,
        ]);

        \$builder->add(\x27sessionId\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27        => Form::class,
            \x27validation_groups\x27 => [
                Form::class,
                \x27determineValidationGroups\x27,
            ],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27mauticform\x27;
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
        return "@bundles/FormBundle/Form/Type/FormType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormType.php");
    }
}
