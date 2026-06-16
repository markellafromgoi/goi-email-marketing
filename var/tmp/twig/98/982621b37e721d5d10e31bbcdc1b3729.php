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

/* @bundles/LeadBundle/EventListener/ImportCompanySubscriber.php */
class __TwigTemplate_38b2c57fec81ba471702f869f751bf32 extends Template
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

use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\LeadBundle\\Event\\ImportInitEvent;
use Mautic\\LeadBundle\\Event\\ImportMappingEvent;
use Mautic\\LeadBundle\\Event\\ImportProcessEvent;
use Mautic\\LeadBundle\\Event\\ImportValidateEvent;
use Mautic\\LeadBundle\\Field\\FieldList;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class ImportCompanySubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FieldList \$fieldList,
        private CorePermissions \$corePermissions,
        private CompanyModel \$companyModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::IMPORT_ON_INITIALIZE    => [\x27onImportInit\x27],
            LeadEvents::IMPORT_ON_FIELD_MAPPING => [\x27onFieldMapping\x27],
            LeadEvents::IMPORT_ON_PROCESS       => [\x27onImportProcess\x27],
            LeadEvents::IMPORT_ON_VALIDATE      => [\x27onValidateImport\x27],
        ];
    }

    /**
     * @throws AccessDeniedException
     */
    public function onImportInit(ImportInitEvent \$event): void
    {
        if (\$event->importIsForRouteObject(\x27companies\x27)) {
            if (!\$this->corePermissions->isGranted(\x27lead:imports:create\x27)) {
                throw new AccessDeniedException(\x27You do not have permission to import companies\x27);
            }

            \$event->objectSingular = \x27company\x27;
            \$event->objectName     = \x27mautic.lead.lead.companies\x27;
            \$event->activeLink     = \x27#mautic_company_index\x27;
            \$event->setIndexRoute(\x27mautic_company_index\x27);
            \$event->stopPropagation();
        }
    }

    public function onFieldMapping(ImportMappingEvent \$event): void
    {
        if (\$event->importIsForRouteObject(\x27companies\x27)) {
            \$specialFields = [
                \x27dateAdded\x27      => \x27mautic.lead.import.label.dateAdded\x27,
                \x27createdByUser\x27  => \x27mautic.lead.import.label.createdByUser\x27,
                \x27dateModified\x27   => \x27mautic.lead.import.label.dateModified\x27,
                \x27modifiedByUser\x27 => \x27mautic.lead.import.label.modifiedByUser\x27,
            ];

            \$event->fields = [
                \x27mautic.lead.company\x27        => \$this->fieldList->getFieldList(false, false, [\x27isPublished\x27 => true, \x27object\x27 => \x27company\x27]),
                \x27mautic.lead.special_fields\x27 => \$specialFields,
            ];
        }
    }

    public function onImportProcess(ImportProcessEvent \$event): void
    {
        if (\$event->importIsForObject(\x27company\x27)) {
            \$merged = \$this->companyModel->import(
                \$event->import->getMatchedFields(),
                \$event->rowData,
                \$event->import->getDefault(\x27owner\x27),
                (bool) \$event->import->getDefault(\x27skip_if_exists\x27)
            );
            \$event->setWasMerged((bool) \$merged);
            \$event->stopPropagation();
        }
    }

    public function onValidateImport(ImportValidateEvent \$event): void
    {
        if (false === \$event->importIsForRouteObject(\x27companies\x27)) {
            return;
        }

        \$matchedFields = \$event->getForm()->getData();
        \$skipIfExists  = ArrayHelper::pickValue(\x27skip_if_exists\x27, \$matchedFields, false);
        \$event->setSkipIfExists((bool) \$skipIfExists);
        unset(\$matchedFields[\x27skip_if_exists\x27]);
        \$event->setOwnerId(\$this->handleValidateOwner(\$matchedFields));

        \$matchedFields = array_map(
            fn (\$value) => is_string(\$value) ? trim(\$value) : \$value,
            array_filter(\$matchedFields)
        );

        if (empty(\$matchedFields)) {
            \$event->getForm()->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.lead.import.matchfields\x27, [], \x27validators\x27)
                )
            );
        }

        \$this->handleValidateRequired(\$event, \$matchedFields);

        \$event->setMatchedFields(\$matchedFields);
    }

    /**
     * @param mixed[] \$matchedFields
     */
    private function handleValidateOwner(array &\$matchedFields): ?int
    {
        \$owner = ArrayHelper::pickValue(\x27owner\x27, \$matchedFields);

        return \$owner ? \$owner->getId() : null;
    }

    /**
     * Validate required fields.
     *
     * Required fields come through as [\x27alias\x27 => \x27label\x27], and
     * \$matchedFields is a zero indexed array, so to calculate the
     * diff, we must array_flip(\$matchedFields) and compare on key.
     *
     * @param mixed[] \$matchedFields
     */
    private function handleValidateRequired(ImportValidateEvent \$event, array &\$matchedFields): void
    {
        \$requiredFields = \$this->fieldList->getFieldList(false, false, [
            \x27isPublished\x27 => true,
            \x27object\x27      => \x27company\x27,
            \x27isRequired\x27  => true,
        ]);

        \$missingRequiredFields = array_diff_key(\$requiredFields, array_flip(\$matchedFields));

        if (count(\$missingRequiredFields)) {
            \$event->getForm()->addError(
                new FormError(
                    \$this->translator->trans(
                        \x27mautic.import.missing.required.fields\x27,
                        [
                            \x27%requiredFields%\x27 => implode(\x27, \x27, \$missingRequiredFields),
                            \x27%fieldOrFields%\x27  => 1 === count(\$missingRequiredFields) ? \x27field\x27 : \x27fields\x27,
                        ],
                        \x27validators\x27
                    )
                )
            );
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
        return "@bundles/LeadBundle/EventListener/ImportCompanySubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ImportCompanySubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ImportCompanySubscriber.php");
    }
}
