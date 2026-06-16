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

/* @bundles/InstallBundle/Install/InstallService.php */
class __TwigTemplate_b25b29fc1f5e310790782ead93118ebc extends Template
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

declare(strict_types=1);

namespace Mautic\\InstallBundle\\Install;

use Doctrine\\Common\\DataFixtures\\Executor\\ORMExecutor;
use Doctrine\\Common\\DataFixtures\\Purger\\ORMPurger;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Configurator\\Configurator;
use Mautic\\CoreBundle\\Configurator\\Step\\StepInterface;
use Mautic\\CoreBundle\\Doctrine\\Loader\\FixturesLoaderInterface;
use Mautic\\CoreBundle\\Helper\\CacheHelper;
use Mautic\\CoreBundle\\Helper\\EncryptionHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Mautic\\CoreBundle\\Release\\ThisRelease;
use Mautic\\InstallBundle\\Configurator\\Step\\DoctrineStep;
use Mautic\\InstallBundle\\Exception\\AlreadyInstalledException;
use Mautic\\InstallBundle\\Exception\\DatabaseVersionTooOldException;
use Mautic\\InstallBundle\\Helper\\SchemaHelper;
use Mautic\\UserBundle\\Entity\\Role;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Bundle\\FrameworkBundle\\Console\\Application;
use Symfony\\Component\\Console\\Input\\ArgvInput;
use Symfony\\Component\\Console\\Output\\BufferedOutput;
use Symfony\\Component\\HttpKernel\\KernelInterface;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasher;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Validator\\ValidatorInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class InstallService
{
    public const CHECK_STEP = 0;

    public const DOCTRINE_STEP = 1;

    public const USER_STEP = 2;

    public const FINAL_STEP = 3;

    public function __construct(
        private Configurator \$configurator,
        private CacheHelper \$cacheHelper,
        protected PathsHelper \$pathsHelper,
        private EntityManager \$entityManager,
        private TranslatorInterface \$translator,
        private KernelInterface \$kernel,
        private ValidatorInterface \$validator,
        private UserPasswordHasher \$hasher,
        private FixturesLoaderInterface \$fixturesLoader,
    ) {
    }

    /**
     * Get step object for given index or appropriate step index.
     *
     * @param int \$index The step number to retrieve
     *
     * @return StepInterface the valid step given installation status
     *
     * @throws \\InvalidArgumentException|AlreadyInstalledException
     */
    public function getStep(int \$index = 0): StepInterface
    {
        // We\x27re going to assume a bit here; if the config file exists already and DB info is provided, assume the app
        // is installed and redirect
        if (\$this->checkIfInstalled()) {
            throw new AlreadyInstalledException();
        }

        \$params = \$this->configurator->getParameters();

        // Check to ensure the installer is in the right place
        if ((empty(\$params)
                || !isset(\$params[\x27db_driver\x27])
                || empty(\$params[\x27db_driver\x27])) && \$index > 1) {
            return \$this->configurator->getStep(self::DOCTRINE_STEP)[0];
        }

        return \$this->configurator->getStep(\$index)[0];
    }

    /**
     * Get local config file location.
     */
    private function localConfig(): string
    {
        return ParameterLoader::getLocalConfigFile(\$this->pathsHelper->getSystemPath(\x27root\x27).\x27/app\x27);
    }

    /**
     * Get local config parameters.
     */
    public function localConfigParameters(): array
    {
        \$localConfigFile = \$this->localConfig();

        if (file_exists(\$localConfigFile)) {
            /** @var array \$parameters */
            \$parameters = [];

            // Load local config to override parameters
            include \$localConfigFile;
            \$localParameters = \$parameters;
        } else {
            \$localParameters = [];
        }

        return \$localParameters;
    }

    /**
     * Checks if the application has been installed and redirects if so.
     */
    public function checkIfInstalled(): bool
    {
        // If the config file doesn\x27t even exist, no point in checking further
        \$localConfigFile = \$this->localConfig();
        if (!file_exists(\$localConfigFile)) {
            return false;
        }

        \$params = \$this->configurator->getParameters();

        // if db_driver and site_url are present then it is assumed all the steps of the installation have been
        // performed; manually deleting these values or deleting the config file will be required to re-enter
        // installation.
        if (empty(\$params[\x27db_driver\x27]) || empty(\$params[\x27site_url\x27])) {
            return false;
        }

        return true;
    }

    /**
     * Translation messages array.
     */
    private function translateMessages(array \$messages): array
    {
        if (empty(\$messages)) {
            return \$messages;
        }

        foreach (\$messages as \$key => \$value) {
            \$messages[\$key] = \$this->translator->trans(\$value);
        }

        return \$messages;
    }

    /**
     * Checks for step\x27s requirements.
     */
    public function checkRequirements(StepInterface \$step): array
    {
        \$messages = \$step->checkRequirements();

        return \$this->translateMessages(\$messages);
    }

    /**
     * Checks for step\x27s optional settings.
     */
    public function checkOptionalSettings(StepInterface \$step): array
    {
        \$messages = \$step->checkOptionalSettings();

        return \$this->translateMessages(\$messages);
    }

    public function saveConfiguration(\$params, ?StepInterface \$step = null, \$clearCache = false): array
    {
        if (\$step instanceof StepInterface) {
            \$params = \$step->update(\$step);
        }

        \$this->configurator->mergeParameters(\$params);

        \$messages = [];
        try {
            \$this->configurator->write();
        } catch (\\RuntimeException) {
            \$messages = [
                \x27error\x27 => \$this->translator->trans(
                    \x27mautic.installer.error.writing.configuration\x27,
                    [],
                    \x27flashes\x27
                ),
            ];
        }

        if (\$clearCache) {
            \$this->cacheHelper->refreshConfig();
        }

        return \$messages;
    }

    /**
     * @return array Validation errors
     */
    public function validateDatabaseParams(array \$dbParams): array
    {
        \$required = [
            \x27driver\x27,
            \x27host\x27,
            \x27name\x27,
            \x27user\x27,
        ];

        \$messages = [];
        foreach (\$required as \$r) {
            if (!isset(\$dbParams[\$r]) || empty(\$dbParams[\$r])) {
                \$messages[\$r] = \$this->translator->trans(
                    \x27mautic.core.value.required\x27,
                    [],
                    \x27validators\x27
                );
            }
        }

        if (!isset(\$dbParams[\x27port\x27]) || (int) \$dbParams[\x27port\x27] <= 0) {
            \$messages[\x27port\x27] = \$this->translator->trans(
                \x27mautic.install.database.port.invalid\x27,
                [],
                \x27validators\x27
            );
        }

        if (!empty(\$dbParams[\x27driver\x27]) && !in_array(\$dbParams[\x27driver\x27], DoctrineStep::getDriverKeys())) {
            \$messages[\x27driver\x27] = \$this->translator->trans(
                \x27mautic.install.database.driver.invalid\x27,
                [\x27%drivers%\x27 => implode(\x27, \x27, DoctrineStep::getDriverKeys())],
                \x27validators\x27
            );
        }

        return \$messages;
    }

    /**
     * Create the database.
     */
    public function createDatabaseStep(StepInterface \$step, array \$dbParams): array
    {
        \$messages = \$this->validateDatabaseParams(\$dbParams);

        if (!empty(\$messages)) {
            return \$messages;
        }

        // Check if connection works and/or create database if applicable
        \$schemaHelper = new SchemaHelper(\$dbParams);

        try {
            \$schemaHelper->testConnection();
            \$schemaHelper->validateDatabaseVersion();

            if (\$schemaHelper->createDatabase()) {
                \$messages = \$this->saveConfiguration(\$dbParams, \$step, true);
                if (empty(\$messages)) {
                    return \$messages;
                }
            }

            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.creating.database\x27,
                [\x27%name%\x27 => \$dbParams[\x27name\x27]],
                \x27flashes\x27
            );
        } catch (DatabaseVersionTooOldException \$e) {
            \$metadata = ThisRelease::getMetadata();

            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.database.version\x27,
                [
                    \x27%currentversion%\x27    => \$e->getCurrentVersion(),
                    \x27%mysqlminversion%\x27   => \$metadata->getMinSupportedMySqlVersion(),
                    \x27%mariadbminversion%\x27 => \$metadata->getMinSupportedMariaDbVersion(),
                ],
                \x27flashes\x27
            );
        } catch (\\Exception \$exception) {
            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.connecting.database\x27,
                [\x27%exception%\x27 => \$exception->getMessage()],
                \x27flashes\x27
            );
        }

        return \$messages;
    }

    /**
     * Create the database schema.
     */
    public function createSchemaStep(array \$dbParams): array
    {
        \$schemaHelper = new SchemaHelper(\$dbParams);
        \$schemaHelper->setEntityManager(\$this->entityManager);

        \$messages = [];
        try {
            if (!\$schemaHelper->installSchema()) {
                \$messages[\x27error\x27] = \$this->translator->trans(
                    \x27mautic.installer.error.no.metadata\x27,
                    [],
                    \x27flashes\x27
                );
            }
        } catch (\\Exception \$exception) {
            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.installing.data\x27,
                [\x27%exception%\x27 => \$exception->getMessage()],
                \x27flashes\x27
            );
        }

        return \$messages;
    }

    /**
     * Load the database fixtures in the database.
     */
    public function createFixturesStep(): array
    {
        \$messages = [];

        try {
            \$this->installDatabaseFixtures();
        } catch (\\Exception \$exception) {
            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.adding.fixtures\x27,
                [\x27%exception%\x27 => \$exception->getMessage()],
                \x27flashes\x27
            );
        }

        return \$messages;
    }

    /**
     * Installs data fixtures for the application.
     *
     * @throws \\InvalidArgumentException
     */
    public function installDatabaseFixtures(): void
    {
        \$fixtures = \$this->fixturesLoader->getFixtures([\x27group_install\x27]);

        if (!\$fixtures) {
            throw new \\InvalidArgumentException(\x27Could not find any fixtures to load with the \"group_install\" group.\x27);
        }

        \$purger = new ORMPurger(\$this->entityManager);
        \$purger->setPurgeMode(ORMPurger::PURGE_MODE_DELETE);
        \$executor = new ORMExecutor(\$this->entityManager, \$purger);
        /*
         * FIXME entity manager does not load configuration if local.php just created by CLI install
         * [error] An error occurred while attempting to add default data
         * An exception occured in driver:
         * SQLSTATE[HY000] [1045] Access refused for user: \x27\x27@\x27@localhost\x27 (mot de passe: NON)
         */
        \$executor->execute(\$fixtures, true);
    }

    /**
     * Create the administrator user.
     */
    public function createAdminUserStep(array \$data): array
    {
        \$entityManager = \$this->entityManager;

        // ensure the username and email are unique
        try {
            /** @var User \$existingUser */
            \$existingUser = \$entityManager->getRepository(User::class)->find(1);
        } catch (\\Exception) {
            \$existingUser = null;
        }

        if (null !== \$existingUser) {
            \$user = \$existingUser;
        } else {
            \$user = new User();
        }

        \$required = [
            \x27firstname\x27,
            \x27lastname\x27,
            \x27username\x27,
            \x27email\x27,
            \x27password\x27,
        ];

        \$messages = [];
        foreach (\$required as \$r) {
            if (!isset(\$data[\$r])) {
                \$messages[\$r] = \$this->translator->trans(
                    \x27mautic.core.value.required\x27,
                    [],
                    \x27validators\x27
                );
            }
        }

        if (!empty(\$messages)) {
            return \$messages;
        }

        \$validations = [];

        \$emailConstraint          = new Assert\\Email();
        \$emailConstraint->message = \$this->translator->trans(\x27mautic.core.email.required\x27, [], \x27validators\x27);

        \$passwordConstraint             = new Assert\\Length([\x27min\x27 => 6]);
        \$passwordConstraint->minMessage = \$this->translator->trans(\x27mautic.install.password.minlength\x27, [], \x27validators\x27);

        \$validations[] = \$this->validator->validate(\$data[\x27email\x27], \$emailConstraint);
        \$validations[] = \$this->validator->validate(\$data[\x27password\x27], \$passwordConstraint);

        \$messages = [];
        foreach (\$validations as \$errors) {
            foreach (\$errors as \$error) {
                \$messages[] = \$error->getMessage();
            }
        }

        if (!empty(\$messages)) {
            return \$messages;
        }

        \$hasher = \$this->hasher;

        \$user->setFirstName(InputHelper::clean(\$data[\x27firstname\x27]));
        \$user->setLastName(InputHelper::clean(\$data[\x27lastname\x27]));
        \$user->setUsername(InputHelper::clean(\$data[\x27username\x27]));
        \$user->setEmail(InputHelper::email(\$data[\x27email\x27]));
        \$user->setPassword(\$hasher->hashPassword(\$user, \$data[\x27password\x27]));

        \$adminRole = null;
        try {
            \$adminRole = \$entityManager->getReference(Role::class, 1);
        } catch (\\Exception \$exception) {
            \$messages[\x27error\x27] = \$this->translator->trans(
                \x27mautic.installer.error.getting.role\x27,
                [\x27%exception%\x27 => \$exception->getMessage()],
                \x27flashes\x27
            );
        }

        if (!empty(\$adminRole)) {
            \$user->setRole(\$adminRole);

            try {
                \$entityManager->persist(\$user);
                \$entityManager->flush();
            } catch (\\Exception \$exception) {
                \$messages[\x27error\x27] = \$this->translator->trans(
                    \x27mautic.installer.error.creating.user\x27,
                    [\x27%exception%\x27 => \$exception->getMessage()],
                    \x27flashes\x27
                );
            }
        }

        return \$messages;
    }

    /**
     * Create the final configuration.
     */
    public function createFinalConfigStep(string \$siteUrl): array
    {
        // Merge final things into the config, wipe the container, and we\x27re done!
        \$finalConfigVars = [
            \x27secret_key\x27 => EncryptionHelper::generateKey(),
            \x27site_url\x27   => \$siteUrl,
        ];

        return \$this->saveConfiguration(\$finalConfigVars, null, true);
    }

    /**
     * Final migration step for install.
     */
    public function finalMigrationStep(): void
    {
        // Add database migrations up to this point since this is a fresh install (must be done at this point
        // after the cache has been rebuilt
        \$input  = new ArgvInput([\x27console\x27, \x27doctrine:migrations:version\x27, \x27--add\x27, \x27--all\x27, \x27--no-interaction\x27]);
        \$output = new BufferedOutput();

        \$application = new Application(\$this->kernel);
        \$application->setAutoExit(false);
        \$application->run(\$input, \$output);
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
        return "@bundles/InstallBundle/Install/InstallService.php";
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
        return new Source("", "@bundles/InstallBundle/Install/InstallService.php", "/var/www/html/mautic/app/bundles/InstallBundle/Install/InstallService.php");
    }
}
