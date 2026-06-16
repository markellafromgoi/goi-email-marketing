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

/* @bundles/IntegrationsBundle/Sync/DAO/Sync/InputOptionsDAO.php */
class __TwigTemplate_83e240cbfac835a3b013a8f4e28f008b extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync;

use DateTimeInterface;
use Mautic\\IntegrationsBundle\\Exception\\InvalidValueException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Object\\Contact;

class InputOptionsDAO
{
    /**
     * @var string
     */
    private \$integration;

    private bool \$firstTimeSync;

    private bool \$disablePush;

    private bool \$disablePull;

    private bool \$disableActivityPush;

    private ?ObjectIdsDAO \$mauticObjectIds;

    private ?ObjectIdsDAO \$integrationObjectIds;

    private ?\\DateTimeInterface \$startDateTime;

    private ?\\DateTimeInterface \$endDateTime;

    private array \$options;

    /**
     * Example \$input:
     * [
     *      \x27integration\x27 => \x27Magento\x27, // required
     *      \x27first-time-sync\x27 => true,
     *      \x27disable-push\x27 => false,
     *      \x27disable-pull\x27 => false,
     *      \x27disable-activity-push\x27 => false,
     *      \x27mautic-object-id\x27 => [\x27contact:12\x27, \x27contact:13\x27] or a ObjectIdsDAO object,
     *      \x27integration-object-id\x27 => [\x27Lead:hfskjdhf\x27, \x27Lead:hfskjdhr\x27] or a ObjectIdsDAO object,
     *      \x27start-datetime\x27 => \x272019-09-12T12:01:20\x27 or a DateTimeInterface object, Expecting UTC timezone
     *      \x27end-datetime\x27 => \x272019-09-12T12:01:20\x27 or a DateTimeInterface object, Expecting UTC timezone
     * ].
     *
     * @throws InvalidValueException
     */
    public function __construct(array \$input)
    {
        if (empty(\$input[\x27integration\x27])) {
            throw new InvalidValueException(\x27An integration must be specified. None provided.\x27);
        }
        \$input                      = \$this->fixNaming(\$input);
        \$this->integration          = \$input[\x27integration\x27];
        \$this->firstTimeSync        = (bool) (\$input[\x27first-time-sync\x27] ?? false);
        \$this->disablePush          = (bool) (\$input[\x27disable-push\x27] ?? false);
        \$this->disablePull          = (bool) (\$input[\x27disable-pull\x27] ?? false);
        \$this->disableActivityPush  = (bool) (\$input[\x27disable-activity-push\x27] ?? false);
        \$this->startDateTime        = \$this->validateDateTime(\$input, \x27start-datetime\x27);
        \$this->endDateTime          = \$this->validateDateTime(\$input, \x27end-datetime\x27);
        \$this->mauticObjectIds      = \$this->validateObjectIds(\$input, \x27mautic-object-id\x27);
        \$this->integrationObjectIds = \$this->validateObjectIds(\$input, \x27integration-object-id\x27);
        \$this->options              = \$this->validateOptions(\$input);
    }

    public function getIntegration(): string
    {
        return \$this->integration;
    }

    public function isFirstTimeSync(): bool
    {
        return \$this->firstTimeSync;
    }

    public function pullIsEnabled(): bool
    {
        return !\$this->disablePull;
    }

    public function activityPushIsEnabled(): bool
    {
        return !\$this->disableActivityPush;
    }

    public function pushIsEnabled(): bool
    {
        return !\$this->disablePush;
    }

    public function getMauticObjectIds(): ?ObjectIdsDAO
    {
        return \$this->mauticObjectIds;
    }

    public function getIntegrationObjectIds(): ?ObjectIdsDAO
    {
        return \$this->integrationObjectIds;
    }

    public function getStartDateTime(): ?\\DateTimeInterface
    {
        return \$this->startDateTime;
    }

    public function getEndDateTime(): ?\\DateTimeInterface
    {
        return \$this->endDateTime;
    }

    public function getOptions(): array
    {
        return \$this->options;
    }

    /**
     * @throws InvalidValueException
     */
    private function validateDateTime(array \$input, string \$optionName): ?\\DateTimeInterface
    {
        if (empty(\$input[\$optionName])) {
            return null;
        }

        if (\$input[\$optionName] instanceof \\DateTimeInterface) {
            return \$input[\$optionName];
        }
        try {
            return is_string(\$input[\$optionName]) ? new \\DateTimeImmutable(\$input[\$optionName], new \\DateTimeZone(\x27UTC\x27)) : null;
        } catch (\\Throwable) {
            throw new InvalidValueException(\"\x27\$input[\$optionName]\x27 is not valid. Use \x27Y-m-d H:i:s\x27 format like \x272018-12-24 20:30:00\x27 or something like \x27-10 minutes\x27\");
        }
    }

    /**
     * @throws InvalidValueException
     */
    private function validateObjectIds(array \$input, string \$optionName): ?ObjectIdsDAO
    {
        if (empty(\$input[\$optionName])) {
            return null;
        }

        if (\$input[\$optionName] instanceof ObjectIdsDAO) {
            return \$input[\$optionName];
        } elseif (is_array(\$input[\$optionName])) {
            return ObjectIdsDAO::createFromCliOptions(\$input[\$optionName]);
        }
        throw new InvalidValueException(\"{\$optionName} option has an unexpected type. Use an array or ObjectIdsDAO object.\");
    }

    /**
     * This method exists only because Mautic leads were renamed to contacts. Users will be able
     * to use the \"contact\" keywoard and developers \"lead\" as the integration bundle use \"lead\" everywhere.
     */
    private function fixNaming(array \$input): array
    {
        if (empty(\$input[\x27mautic-object-id\x27])) {
            return \$input;
        }

        if (!is_array(\$input[\x27mautic-object-id\x27])) {
            return \$input;
        }

        foreach (\$input[\x27mautic-object-id\x27] as \$key => \$mauticObjectId) {
            \$input[\x27mautic-object-id\x27][\$key] = preg_replace(
                \x27/^contact:/\x27,
                Contact::NAME.\x27:\x27,
                \"\$mauticObjectId\"
            );
        }

        return \$input;
    }

    private function validateOptions(array \$input): array
    {
        if (is_array(\$input[\x27options\x27] ?? null)) {
            return \$input[\x27options\x27];
        }

        \$options = [];

        if (is_array(\$input[\x27option\x27] ?? null)) {
            foreach (\$input[\x27option\x27] as \$option) {
                \$parsedOption = explode(\x27:\x27, \$option);
                if (2 === count(\$parsedOption)) {
                    \$options[\$parsedOption[0]] = \$parsedOption[1];
                }
            }
        }

        return \$options;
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
        return "@bundles/IntegrationsBundle/Sync/DAO/Sync/InputOptionsDAO.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/DAO/Sync/InputOptionsDAO.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/DAO/Sync/InputOptionsDAO.php");
    }
}
