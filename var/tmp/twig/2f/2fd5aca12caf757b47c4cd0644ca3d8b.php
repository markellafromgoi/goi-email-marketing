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

/* @bundles/InstallBundle/Configurator/Form/CheckStepType.php */
class __TwigTemplate_abd3a9c345992bc177024c936cb8d63b extends Template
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
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class CheckStepType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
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

        \$builder->add(\x27site_url\x27, HiddenType::class);
        \$builder->add(\x27cache_path\x27, HiddenType::class);
        \$builder->add(\x27log_path\x27, HiddenType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27install_check_step\x27;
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
        return "@bundles/InstallBundle/Configurator/Form/CheckStepType.php";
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
        return new Source("", "@bundles/InstallBundle/Configurator/Form/CheckStepType.php", "/var/www/html/mautic/app/bundles/InstallBundle/Configurator/Form/CheckStepType.php");
    }
}
