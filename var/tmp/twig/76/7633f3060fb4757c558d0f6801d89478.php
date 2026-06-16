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

/* @bundles/LeadBundle/EventListener/ImportUrlValidationSubscriber.php */
class __TwigTemplate_4de608928f8c9fe606bb51806428231d extends Template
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

final class ImportUrlValidationSubscriber implements EventSubscriberInterface
{
    /**
     * Cached mapping of url/website fields.
     *
     * Keys are field aliases, values are either \x27url\x27 or \x27website\x27.
     *
     * @var array<string,\x27url\x27|\x27website\x27>|null
     */
    private ?array \$urlFields = null;

    public function __construct(
        private FieldModel \$fieldModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::IMPORT_ON_PROCESS => [\x27onImportProcess\x27, 210],
        ];
    }

    /**
     * Validate URL fields during CSV import (lead + company).
     *
     * @throws ImportRowFailedException
     */
    public function onImportProcess(ImportProcessEvent \$event): void
    {
        if (!in_array(\$event->import->getObject(), [\x27lead\x27, \x27company\x27], true)) {
            return;
        }

        foreach (\$this->getUrlFields() as \$alias => \$type) {
            \$this->validateUrlField(
                \$event->import->getMatchedFields(),
                \$event->rowData,
                \$alias,
                \$type
            );
        }
    }

    /**
     * Validate one field value if it\x27s url/website.
     *
     * @param array<string, string>      \$mappedData Matched fields
     * @param array<string, string|null> \$rowData    Row data keyed by field alias
     * @param string                     \$alias      Field alias
     * @param \x27url\x27|\x27website\x27            \$type       Field type
     *
     * @throws ImportRowFailedException
     */
    private function validateUrlField(
        array \$mappedData,
        array \$rowData,
        string \$alias,
        string \$type,
    ): void {
        \$new_alias = array_search(\$alias, \$mappedData, true);

        if (false === \$new_alias) {
            return;
        }

        \$value = trim((string) \$rowData[\$new_alias]);

        if (\x27\x27 === \$value) {
            return;
        }

        if (in_array(\$type, [\x27url\x27, \x27website\x27], true)) {
            \$lower = strtolower(\$value);

            if (str_starts_with(\$lower, \x27data:\x27)) {
                \$message = sprintf(
                    \x27Row skipped: invalid value \"%s\" for field \"%s\". %s\x27,
                    \$value,
                    \$alias,
                    \x27data: protocol is not allowed.\x27
                );
                throw new ImportRowFailedException(\$message);
            }
        }
    }

    /**
     * Get all published url/website fields (cached).
     *
     * @return array<string,\x27url\x27|\x27website\x27> keyed by field alias
     */
    private function getUrlFields(): array
    {
        if (null !== \$this->urlFields) {
            return \$this->urlFields;
        }

        \$this->urlFields = [];

        \$fields = \$this->fieldModel->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27f.isPublished\x27,
                        \x27expr\x27   => \x27eq\x27,
                        \x27value\x27  => true,
                    ],
                    [
                        \x27column\x27 => \x27f.type\x27,
                        \x27expr\x27   => \x27in\x27,
                        \x27value\x27  => [\x27url\x27, \x27website\x27],
                    ],
                ],
            ],
            \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
            \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
        ]);

        foreach (\$fields as \$field) {
            \$this->urlFields[\$field[\x27alias\x27]] = \$field[\x27type\x27];
        }

        return \$this->urlFields;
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
        return "@bundles/LeadBundle/EventListener/ImportUrlValidationSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ImportUrlValidationSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ImportUrlValidationSubscriber.php");
    }
}
