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

/* @bundles/LeadBundle/EventListener/ImportContactSubscriber.php */
class __TwigTemplate_7684a3b3937f8de056bf8aacc700f344 extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\LeadBundle\\Entity\\Tag;
use Mautic\\LeadBundle\\Event\\ImportInitEvent;
use Mautic\\LeadBundle\\Event\\ImportMappingEvent;
use Mautic\\LeadBundle\\Event\\ImportProcessEvent;
use Mautic\\LeadBundle\\Event\\ImportValidateEvent;
use Mautic\\LeadBundle\\Field\\FieldList;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class ImportContactSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FieldList \$fieldList,
        private CorePermissions \$corePermissions,
        private LeadModel \$contactModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::IMPORT_ON_INITIALIZE    => \x27onImportInit\x27,
            LeadEvents::IMPORT_ON_FIELD_MAPPING => \x27onFieldMapping\x27,
            LeadEvents::IMPORT_ON_PROCESS       => \x27onImportProcess\x27,
            LeadEvents::IMPORT_ON_VALIDATE      => \x27onValidateImport\x27,
        ];
    }

    /**
     * @throws AccessDeniedException
     */
    public function onImportInit(ImportInitEvent \$event): void
    {
        if (\$event->importIsForRouteObject(\x27contacts\x27)) {
            if (!\$this->corePermissions->isGranted(\x27lead:imports:create\x27)) {
                throw new AccessDeniedException(\x27You do not have permission to import contacts\x27);
            }

            \$event->objectSingular = \x27lead\x27;
            \$event->objectName     = \x27mautic.lead.leads\x27;
            \$event->activeLink     = \x27#mautic_contact_index\x27;
            \$event->setIndexRoute(\x27mautic_contact_index\x27);
            \$event->stopPropagation();
        }
    }

    public function onFieldMapping(ImportMappingEvent \$event): void
    {
        if (\$event->importIsForRouteObject(\x27contacts\x27)) {
            \$specialFields = [
                \x27dateAdded\x27      => \x27mautic.lead.import.label.dateAdded\x27,
                \x27createdByUser\x27  => \x27mautic.lead.import.label.createdByUser\x27,
                \x27dateModified\x27   => \x27mautic.lead.import.label.dateModified\x27,
                \x27modifiedByUser\x27 => \x27mautic.lead.import.label.modifiedByUser\x27,
                \x27lastActive\x27     => \x27mautic.lead.import.label.lastActive\x27,
                \x27dateIdentified\x27 => \x27mautic.lead.import.label.dateIdentified\x27,
                \x27ip\x27             => \x27mautic.lead.import.label.ip\x27,
                \x27stage\x27          => \x27mautic.lead.import.label.stage\x27,
                \x27doNotEmail\x27     => \x27mautic.lead.import.label.doNotEmail\x27,
                \x27ownerusername\x27  => \x27mautic.lead.import.label.ownerusername\x27,
                \x27tags\x27           => \x27mautic.lead.import.label.tags\x27,
            ];

            // Add ID to lead fields to allow matching import contacts by identifier
            \$contactFields = array_merge([\x27id\x27 => \x27mautic.lead.import.label.id\x27], \$this->fieldList->getFieldList(false, false));

            \$event->fields = [
                \x27mautic.lead.contact\x27        => \$contactFields,
                \x27mautic.lead.company\x27        => \$this->fieldList->getFieldList(false, false, [\x27isPublished\x27 => true, \x27object\x27 => \x27company\x27]),
                \x27mautic.lead.special_fields\x27 => \$specialFields,
            ];
        }
    }

    public function onImportProcess(ImportProcessEvent \$event): void
    {
        if (\$event->importIsForObject(\x27lead\x27)) {
            \$merged = \$this->contactModel->import(
                \$event->import->getMatchedFields(),
                \$event->rowData,
                \$event->import->getDefault(\x27owner\x27),
                \$event->import->getDefault(\x27list\x27),
                \$event->import->getDefault(\x27tags\x27),
                true,
                \$event->eventLog,
                (int) \$event->import->getId(),
                (bool) \$event->import->getDefault(\x27skip_if_exists\x27)
            );
            \$event->setWasMerged((bool) \$merged);
            \$event->stopPropagation();
        }
    }

    public function onValidateImport(ImportValidateEvent \$event): void
    {
        if (false === \$event->importIsForRouteObject(\x27contacts\x27)) {
            return;
        }

        \$matchedFields = \$event->getForm()->getData();

        \$skipIfExists = ArrayHelper::pickValue(\x27skip_if_exists\x27, \$matchedFields, false);
        \$event->setSkipIfExists((bool) \$skipIfExists);
        \$event->setOwnerId(\$this->handleValidateOwner(\$matchedFields));
        \$event->setList(\$this->handleValidateList(\$matchedFields));
        \$event->setTags(\$this->handleValidateTags(\$matchedFields));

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
     * @param mixed[] \$matchedFields
     */
    private function handleValidateList(array &\$matchedFields): ?int
    {
        return ArrayHelper::pickValue(\x27list\x27, \$matchedFields);
    }

    /**
     * @param mixed[] \$matchedFields
     *
     * @return mixed[]
     */
    private function handleValidateTags(array &\$matchedFields): array
    {
        // In case \$matchedFields[\x27tags\x27] === null ...
        \$tags = ArrayHelper::pickValue(\x27tags\x27, \$matchedFields, []);
        // ...we must ensure we pass an [] to array_map
        \$tags = \$tags instanceof ArrayCollection ? \$tags->toArray() : [];

        return array_map(fn (Tag \$tag) => \$tag->getTag(), \$tags);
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
            \x27object\x27      => \x27lead\x27,
            \x27isRequired\x27  => true,
        ]);

        \$missingRequiredFields = array_diff_key(\$requiredFields, array_flip(\$matchedFields));

        // Check for the presense of company mapped fields
        \$companyFields = array_filter(\$matchedFields, fn (\$fieldname) => is_string(\$fieldname) && str_starts_with(\$fieldname, \x27company\x27));

        // If we have any, ensure all required company fields are mapped.
        if (count(\$companyFields)) {
            \$companyRequiredFields = \$this->fieldList->getFieldList(false, false, [
                \x27isPublished\x27 => true,
                \x27object\x27      => \x27company\x27,
                \x27isRequired\x27  => true,
            ]);

            \$companyMissingRequiredFields = array_diff_key(\$companyRequiredFields, array_flip(\$matchedFields));

            if (count(\$companyMissingRequiredFields)) {
                \$missingRequiredFields = array_merge(\$missingRequiredFields, \$companyMissingRequiredFields);
            }
        }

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
        return "@bundles/LeadBundle/EventListener/ImportContactSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ImportContactSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ImportContactSubscriber.php");
    }
}
