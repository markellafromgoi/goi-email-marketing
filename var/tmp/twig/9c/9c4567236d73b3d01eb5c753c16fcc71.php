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

/* @bundles/InstallBundle/Config/config.php */
class __TwigTemplate_d862e56f87a5548b23544af7aa534a0c extends Template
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

return [
    \x27routes\x27 => [
        \x27public\x27 => [
            \x27mautic_installer_home\x27 => [
                \x27path\x27       => \x27/installer\x27,
                \x27controller\x27 => \x27Mautic\\InstallBundle\\Controller\\InstallController::stepAction\x27,
            ],
            \x27mautic_installer_remove_slash\x27 => [
                \x27path\x27       => \x27/installer/\x27,
                \x27controller\x27 => \x27Mautic\\CoreBundle\\Controller\\CommonController::removeTrailingSlashAction\x27,
            ],
            \x27mautic_installer_step\x27 => [
                \x27path\x27       => \x27/installer/step/{index}\x27,
                \x27controller\x27 => \x27Mautic\\InstallBundle\\Controller\\InstallController::stepAction\x27,
            ],
            \x27mautic_installer_final\x27 => [
                \x27path\x27       => \x27/installer/final\x27,
                \x27controller\x27 => \x27Mautic\\InstallBundle\\Controller\\InstallController::finalAction\x27,
            ],
            \x27mautic_installer_catchcall\x27 => [
                \x27path\x27         => \x27/installer/{noerror}\x27,
                \x27controller\x27   => \x27Mautic\\InstallBundle\\Controller\\InstallController::stepAction\x27,
                \x27requirements\x27 => [
                    \x27noerror\x27 => \x27^(?).+\x27,
                ],
            ],
        ],
    ],

    \x27services\x27 => [
        \x27fixtures\x27 => [
            \x27mautic.install.fixture.lead_field\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\InstallFixtures\\ORM\\LeadFieldData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27translator\x27],
            ],
            \x27mautic.install.fixture.role\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\InstallFixtures\\ORM\\RoleData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27translator\x27],
            ],
            \x27mautic.install.fixture.report_data\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\InstallFixtures\\ORM\\LoadReportData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.install.configurator.step.check\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\Configurator\\Step\\CheckStep::class,
                \x27arguments\x27 => [
                    \x27mautic.configurator\x27,
                    \x27%kernel.project_dir%\x27,
                    \x27request_stack\x27,
                    \x27mautic.cipher.openssl\x27,
                ],
                \x27tag\x27          => \x27mautic.configurator.step\x27,
                \x27tagArguments\x27 => [
                    \x27priority\x27 => 0,
                ],
            ],
            \x27mautic.install.configurator.step.doctrine\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\Configurator\\Step\\DoctrineStep::class,
                \x27arguments\x27 => [
                    \x27mautic.configurator\x27,
                ],
                \x27tag\x27          => \x27mautic.configurator.step\x27,
                \x27tagArguments\x27 => [
                    \x27priority\x27 => 1,
                ],
            ],
            \x27mautic.install.configurator.step.user\x27 => [
                \x27class\x27        => Mautic\\InstallBundle\\Configurator\\Step\\UserStep::class,
                \x27tag\x27          => \x27mautic.configurator.step\x27,
                \x27tagArguments\x27 => [
                    \x27priority\x27 => 2,
                ],
            ],
            \x27mautic.install.service\x27 => [
                \x27class\x27     => Mautic\\InstallBundle\\Install\\InstallService::class,
                \x27arguments\x27 => [
                    \x27mautic.configurator\x27,
                    \x27mautic.helper.cache\x27,
                    \x27mautic.helper.paths\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27translator\x27,
                    \x27kernel\x27,
                    \x27validator\x27,
                    \x27security.password_hasher\x27,
                    \x27mautic.doctrine.loader.mautic_fixtures_loader\x27,
                ],
            ],
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/InstallBundle/Config/config.php";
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
        return new Source("", "@bundles/InstallBundle/Config/config.php", "/var/www/html/mautic/app/bundles/InstallBundle/Config/config.php");
    }
}
