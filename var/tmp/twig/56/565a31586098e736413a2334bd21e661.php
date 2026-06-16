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

/* @bundles/PointBundle/Form/Type/PointType.php */
class __TwigTemplate_5c4ace86bd2ddd7084d8730458312e65 extends Template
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
use Mautic\\PointBundle\\Entity\\Point;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Point>
 */
class PointType extends AbstractType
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
            \x27type\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$options[\x27pointActions\x27][\x27choices\x27],
                \x27placeholder\x27       => \x27\x27,
                \x27label\x27             => \x27mautic.point.form.type\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27onchange\x27 => \x27Mautic.getPointActionPropertiesForm(this.value);\x27,
                ],
            ]
        );

        \$builder->add(
            \x27delta\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.point.action.delta\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.point.action.delta.help\x27,
                ],
                \x27scale\x27 => 0,
            ]
        );

        \$type = (!empty(\$options[\x27actionType\x27])) ? \$options[\x27actionType\x27] : \$options[\x27data\x27]->getType();

        if (\$type && !empty(\$options[\x27pointActions\x27][\x27actions\x27][\$type][\x27formType\x27])) {
            \$formType   = \$options[\x27pointActions\x27][\x27actions\x27][\$type][\x27formType\x27];
            \$properties = (\$options[\x27data\x27]) ? \$options[\x27data\x27]->getProperties() : [];
            \$builder->add(
                \x27properties\x27,
                \$formType,
                [
                    \x27label\x27 => false,
                    \x27data\x27  => \$properties,
                ]
            );
        }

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

        if (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27] instanceof Point) {
            \$readonly = !\$this->security->hasEntityAccess(
                \x27point:points:publishown\x27,
                \x27point:points:publishother\x27,
                \$options[\x27data\x27]->getCreatedBy()
            );

            \$data = \$options[\x27data\x27]->isPublished(false);
        } elseif (!\$this->security->isGranted(\x27point:points:publishown\x27)) {
            \$readonly = true;
            \$data     = false;
        } else {
            \$readonly = false;
            \$data     = true;
        }

        \$builder->add(
            \x27isPublished\x27,
            YesNoButtonGroupType::class,
            [
                \x27data\x27 => \$data,
                \x27attr\x27 => [
                    \x27readonly\x27 => \$readonly,
                ],
            ]
        );

        \$builder->add(
            \x27repeatable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27     => \x27mautic.point.form.repeat\x27,
                \x27data\x27      => \$options[\x27data\x27]->getRepeatable() ?: false,
                \x27attr\x27      => [
                    \x27tooltip\x27 => \x27mautic.point.form.repeat.help\x27,
                ],
                \x27yes_label\x27 => \x27mautic.point.form.repeat.yes\x27,
                \x27no_label\x27  => \x27mautic.point.form.repeat.no\x27,
            ]
        );

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27point\x27,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([\x27data_class\x27 => Point::class]);
        \$resolver->setRequired([\x27pointActions\x27]);
        \$resolver->setDefined([\x27actionType\x27]);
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
        return "@bundles/PointBundle/Form/Type/PointType.php";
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
        return new Source("", "@bundles/PointBundle/Form/Type/PointType.php", "/var/www/html/mautic/app/bundles/PointBundle/Form/Type/PointType.php");
    }
}
