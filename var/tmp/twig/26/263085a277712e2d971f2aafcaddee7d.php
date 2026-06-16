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

/* @bundles/StageBundle/Form/Type/StageType.php */
class __TwigTemplate_e328952aeeba079ec813ee503e700965 extends Template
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

namespace Mautic\\StageBundle\\Form\\Type;

use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Mautic\\StageBundle\\Entity\\Stage;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Stage>
 */
class StageType extends AbstractType
{
    public function __construct(
        private CorePermissions \$security,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27stage\x27, \$options));

        \$builder->add(\x27description\x27, TextareaType::class, [
            \x27label\x27      => \x27mautic.core.description\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
            \x27required\x27   => false,
        ]);
        \$builder->add(\x27name\x27, TextType::class, [
            \x27label\x27      => \x27mautic.core.name\x27,
            \x27label_attr\x27 => [
                \x27class\x27 => \x27control-label\x27,
            ], \x27attr\x27 => [
                \x27class\x27 => \x27form-control\x27,
            ], ]);
        \$builder->add(\x27weight\x27, NumberType::class, [
            \x27label\x27      => \x27mautic.stage.action.weight\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.stage.action.weight.help\x27,
            ],
            \x27scale\x27    => 0,
            \x27required\x27 => false,
        ]);

        if (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27] instanceof Stage) {
            \$readonly = !\$this->security->hasEntityAccess(
                \x27stage:stages:publishown\x27,
                \x27stage:stages:publishother\x27,
                \$options[\x27data\x27]->getCreatedBy()
            );

            \$data = \$options[\x27data\x27]->isPublished(false);
        } elseif (!\$this->security->isGranted(\x27stage:stages:publishown\x27)) {
            \$readonly = true;
            \$data     = false;
        } else {
            \$readonly = false;
            \$data     = true;
        }

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27data\x27 => \$data,
            \x27attr\x27 => [
                \x27readonly\x27 => \$readonly,
            ],
        ]);

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27stage\x27,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27 => Stage::class,
        ]);

        \$resolver->setDefined([\x27stageActions\x27, \x27actionType\x27]);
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
        return "@bundles/StageBundle/Form/Type/StageType.php";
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
        return new Source("", "@bundles/StageBundle/Form/Type/StageType.php", "/var/www/html/mautic/app/bundles/StageBundle/Form/Type/StageType.php");
    }
}
