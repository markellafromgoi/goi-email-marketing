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

/* @bundles/LeadBundle/EventListener/ImportDateValidationSubscriber.php */
class __TwigTemplate_c4549f66f827d15a61d2fe3655c2e170 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Event\\ImportProcessEvent;
use Mautic\\LeadBundle\\Exception\\ImportRowFailedException;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class ImportDateValidationSubscriber implements EventSubscriberInterface
{
    /**
     * Cached mapping of date/datetime fields.
     *
     * Keys are field aliases, values are either \x27date\x27 or \x27datetime\x27.
     *
     * @var array<string,\x27date\x27|\x27datetime\x27>|null
     */
    private ?array \$dateFields = null;

    public function __construct(
        private FieldModel \$fieldModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::IMPORT_ON_PROCESS => [\x27onImportProcess\x27, 100],
        ];
    }

    /**
     * @throws ImportRowFailedException
     */
    public function onImportProcess(ImportProcessEvent \$event): void
    {
        if (!in_array(\$event->import->getObject(), [\x27lead\x27, \x27company\x27], true)) {
            return;
        }
        foreach (\$this->getDateFields() as \$alias => \$type) {
            \$this->validateDateTimeField(\$event->import->getMatchedFields(), \$event->rowData, \$alias, \$type);
        }
    }

    /**
     * Validate one field value if it\x27s date/datetime.
     *
     * @param array<string, string>      \$mappedData Matched fields
     * @param array<string, string|null> \$rowData    Row data keyed by field alias
     * @param string                     \$alias      Field alias
     * @param \x27date\x27|\x27datetime\x27          \$type       Field type
     *
     * @throws ImportRowFailedException
     */
    private function validateDateTimeField(array \$mappedData, array \$rowData, string \$alias, string \$type): void
    {
        \$newAlias = array_search(\$alias, \$mappedData, true);

        if (false === \$newAlias) {
            return;
        }

        \$value = trim((string) (\$rowData[\$newAlias] ?? \x27\x27));

        if (\x27\x27 === \$value) {
            return;
        }

        switch (\$type) {
            case \x27datetime\x27:
                \$this->createDate(\x27Y-m-d H:i:s\x27, \$value, \$alias, \x27Only YYYY-MM-DD HH:MM:SS format is supported.\x27);
                break;
            case \x27date\x27:
                \$this->createDate(\x27Y-m-d\x27, \$value, \$alias, \x27Only YYYY-MM-DD format is supported.\x27);
                break;
        }
    }

    /**
     * Get all published date/datetime fields (cached).
     *
     * @return array<string,\x27date\x27|\x27datetime\x27> keyed by field alias
     */
    private function getDateFields(): array
    {
        if (null !== \$this->dateFields) {
            return \$this->dateFields;
        }

        \$this->dateFields = [];
        \$fields           = \$this->fieldModel->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [\x27column\x27 => \x27f.isPublished\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => true],
                    [\x27column\x27 => \x27f.type\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => [\x27date\x27, \x27datetime\x27]],
                ],
            ],
            \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
            \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
        ]);

        foreach (\$fields as \$field) {
            \$this->dateFields[\$field[\x27alias\x27]] = \$field[\x27type\x27];
        }

        return \$this->dateFields;
    }

    private function createDate(string \$format, string \$value, string \$alias, string \$errorMessage): void
    {
        \$dt = \\DateTime::createFromFormat(\$format, \$value);

        \$errors = \$dt ? \\DateTime::getLastErrors() : null;
        if (!\$dt || (\$errors && (\$errors[\x27warning_count\x27] > 0 || \$errors[\x27error_count\x27] > 0))) {
            \$message = sprintf(
                \x27Row skipped: invalid value \"%s\" for field \"%s\". %s\x27,
                \$value,
                \$alias,
                \$errorMessage
            );
            throw new ImportRowFailedException(\$message);
        }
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
        return "@bundles/LeadBundle/EventListener/ImportDateValidationSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ImportDateValidationSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ImportDateValidationSubscriber.php");
    }
}
