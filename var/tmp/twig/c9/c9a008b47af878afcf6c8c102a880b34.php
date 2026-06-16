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

/* @bundles/InstallBundle/Configurator/Form/DoctrineStepType.php */
class __TwigTemplate_63f3653a1da2069c6e6913c78d0e94ef extends Template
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

namespace Mautic\\InstallBundle\\Configurator\\Form;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\InstallBundle\\Configurator\\Step\\DoctrineStep;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Choice;

/**
 * Doctrine Form Type.
 *
 * @author Fabien Potencier <fabien@symfony.com>
 *
 * @note   This class is based on Sensio\\Bundle\\DistributionBundle\\Configurator\\Form\\DoctrineStepType
 *
 * @extends AbstractType<mixed>
 */
class DoctrineStepType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27driver\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => array_flip(DoctrineStep::getDrivers()),
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.install.form.database.driver\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27       => false,
                \x27required\x27          => true,
                \x27attr\x27              => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27constraints\x27       => [
                    new Choice(
                        [
                            \x27callback\x27 => \x27\\Mautic\\InstallBundle\\Configurator\\Step\\DoctrineStep::getDriverKeys\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27host\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.host\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27port\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.port\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27table_prefix\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.table.prefix\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27user\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.user\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27password\x27,
            PasswordType::class,
            [
                \x27label\x27      => \x27mautic.install.form.database.password\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-lock-fill\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27backup_tables\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.install.form.existing_tables\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27  => \x27mautic.install.form.existing_tables_descr\x27,
                    \x27onchange\x27 => \x27MauticInstaller.toggleBackupPrefix();\x27,
                ],
            ]
        );

        \$builder->add(
            \x27backup_prefix\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.backup_prefix\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27pre_extra_buttons\x27 => [
                    [
                        \x27name\x27  => \x27next\x27,
                        \x27label\x27 => \x27mautic.install.next.step\x27,
                        \x27type\x27  => \x27submit\x27,
                        \x27attr\x27  => [
                            \x27class\x27   => \x27btn btn-success pull-right btn-next\x27,
                            \x27icon\x27    => \x27ri-arrow-right-circle-line\x27,
                            \x27onclick\x27 => \x27MauticInstaller.showWaitMessage(event);\x27,
                        ],
                    ],
                ],
                \x27apply_text\x27  => \x27\x27,
                \x27save_text\x27   => \x27\x27,
                \x27cancel_text\x27 => \x27\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27install_doctrine_step\x27;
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
        return "@bundles/InstallBundle/Configurator/Form/DoctrineStepType.php";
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
        return new Source("", "@bundles/InstallBundle/Configurator/Form/DoctrineStepType.php", "/var/www/html/mautic/app/bundles/InstallBundle/Configurator/Form/DoctrineStepType.php");
    }
}
