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

/* @bundles/PointBundle/Form/Type/TriggerType.php */
class __TwigTemplate_36e23687eadba8417db40a2fc582da83 extends Template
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

namespace Mautic\\PointBundle\\Form\\Type;

use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\PointBundle\\Entity\\Trigger;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Trigger>
 */
class TriggerType extends AbstractType
{
    public function __construct(
        private CorePermissions \$security,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27point\x27, \$options));

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.core.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27point\x27,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(
            \x27points\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.point.trigger.form.points\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.point.trigger.form.points_descr\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$color = \$options[\x27data\x27]->getColor();

        \$builder->add(
            \x27color\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.point.trigger.form.color\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27data-toggle\x27 => \x27color\x27,
                    \x27tooltip\x27     => \x27mautic.point.trigger.form.color_descr\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (!empty(\$color)) ? \$color : \x27a0acb8\x27,
                \x27empty_data\x27 => \x27a0acb8\x27,
            ]
        );

        \$builder->add(
            \x27group\x27,
            GroupListType::class,
            [
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.point.group.form.group_descr\x27,
                ],
            ]
        );

        \$builder->add(
            \x27triggerExistingLeads\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.point.trigger.form.existingleads\x27,
            ]
        );

        if (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27]->getId()) {
            \$readonly = !\$this->security->isGranted(\x27point:triggers:publish\x27);
            \$data     = \$options[\x27data\x27]->isPublished(false);
        } elseif (!\$this->security->isGranted(\x27point:triggers:publish\x27)) {
            \$readonly = true;
            \$data     = false;
        } else {
            \$readonly = false;
            \$data     = false;
        }

        \$builder->add(
            \x27isPublished\x27,
            YesNoButtonGroupType::class,
            [
                \x27data\x27      => \$data,
                \x27attr\x27      => [
                    \x27readonly\x27 => \$readonly,
                ],
            ]
        );

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(
            \x27sessionId\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Trigger::class,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27pointtrigger\x27;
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
        return "@bundles/PointBundle/Form/Type/TriggerType.php";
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
        return new Source("", "@bundles/PointBundle/Form/Type/TriggerType.php", "/var/www/html/mautic/app/bundles/PointBundle/Form/Type/TriggerType.php");
    }
}
