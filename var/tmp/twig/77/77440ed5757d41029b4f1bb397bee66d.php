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

/* @bundles/LeadBundle/Model/CompanyModel.php */
class __TwigTemplate_d08c474fa8e7e3b6e68727e5dc80a673 extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\DBAL\\Query\\Expression\\ExpressionBuilder;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Form\\RequestTrait;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Helper\\EmailValidator;
use Mautic\\LeadBundle\\Deduplicate\\CompanyDeduper;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\CompanyLead;
use Mautic\\LeadBundle\\Entity\\CompanyRepository;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Event\\CompanyEvent;
use Mautic\\LeadBundle\\Event\\CompanyMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadChangeCompanyEvent;
use Mautic\\LeadBundle\\Exception\\UniqueFieldNotFoundException;
use Mautic\\LeadBundle\\Field\\FieldList;
use Mautic\\LeadBundle\\Form\\Type\\CompanyType;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\UserBundle\\Entity\\User;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends CommonFormModel<Company>
 *
 * @implements AjaxLookupModelInterface<Company>
 */
class CompanyModel extends CommonFormModel implements AjaxLookupModelInterface
{
    use DefaultValueTrait;
    use RequestTrait;

    /**
     * @var array
     */
    protected \$companyFields;

    /**
     * @var array
     */
    private \$fields = [];

    private bool \$repoSetup = false;

    public function __construct(
        protected FieldModel \$leadFieldModel,
        protected EmailValidator \$emailValidator,
        protected CompanyDeduper \$companyDeduper,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
        private FieldList \$fieldList,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @param Company \$entity
     * @param bool    \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        // Update leads primary company name
        \$this->setEntityDefaultValues(\$entity, \x27company\x27);
        \$this->getCompanyLeadRepository()->updateLeadsPrimaryCompanyName(\$entity);

        parent::saveEntity(\$entity, \$unlock);
    }

    /**
     * Save an array of entities.
     *
     * @param array \$entities
     * @param bool  \$unlock
     */
    public function saveEntities(\$entities, \$unlock = true): void
    {
        // Update leads primary company name
        foreach (\$entities as \$entity) {
            \$this->setEntityDefaultValues(\$entity, \x27company\x27);
            \$this->getCompanyLeadRepository()->updateLeadsPrimaryCompanyName(\$entity);
        }
        parent::saveEntities(\$entities, \$unlock);
    }

    public function getRepository(): CompanyRepository
    {
        \$repo = \$this->em->getRepository(Company::class);

        if (!\$this->repoSetup) {
            \$this->repoSetup = true;
            \$repo->setDispatcher(\$this->dispatcher);
            // set the point trigger model in order to get the color code for the lead
            \$fields = \$this->fieldList->getFieldList(true, true, [\x27isPublished\x27 => true, \x27object\x27 => \x27company\x27]);

            \$searchFields = [];
            foreach (\$fields as \$groupFields) {
                \$searchFields = array_merge(\$searchFields, array_keys(\$groupFields));
            }
            \$repo->setAvailableSearchFields(\$searchFields);
        }

        return \$repo;
    }

    /**
     * @return \\Mautic\\LeadBundle\\Entity\\CompanyLeadRepository
     */
    public function getCompanyLeadRepository()
    {
        return \$this->em->getRepository(CompanyLead::class);
    }

    public function getPermissionBase(): string
    {
        // We are using lead:leads in the CompanyController so this should match to prevent a BC break
        return \x27lead:leads\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getPrimaryIdentifier\x27;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Company) {
            throw new MethodNotAllowedHttpException([\x27Company\x27]);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(CompanyType::class, \$entity, \$options);
    }

    public function getEntity(\$id = null): ?Company
    {
        if (null === \$id) {
            return new Company();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @return mixed
     */
    public function getUserCompanies()
    {
        \$user = (!\$this->security->isGranted(\x27lead:leads:viewother\x27)) ?
            \$this->userHelper->getUser() : false;

        return \$this->em->getRepository(Company::class)->getCompanies(\$user);
    }

    /**
     * Reorganizes a field list to be keyed by field\x27s group then alias.
     */
    public function organizeFieldsByGroup(\$fields): array
    {
        \$array = [];

        foreach (\$fields as \$field) {
            if (\$field instanceof LeadField) {
                \$alias = \$field->getAlias();
                if (\x27company\x27 === \$field->getObject()) {
                    \$group                          = \$field->getGroup();
                    \$array[\$group][\$alias][\x27id\x27]    = \$field->getId();
                    \$array[\$group][\$alias][\x27group\x27] = \$group;
                    \$array[\$group][\$alias][\x27label\x27] = \$field->getLabel();
                    \$array[\$group][\$alias][\x27alias\x27] = \$alias;
                    \$array[\$group][\$alias][\x27type\x27]  = \$field->getType();
                }
            } else {
                \$alias   = \$field[\x27alias\x27];
                \$field[] = \$alias;
                if (\x27company\x27 === \$field[\x27object\x27]) {
                    \$group                          = \$field[\x27group\x27];
                    \$array[\$group][\$alias][\x27id\x27]    = \$field[\x27id\x27];
                    \$array[\$group][\$alias][\x27group\x27] = \$group;
                    \$array[\$group][\$alias][\x27label\x27] = \$field[\x27label\x27];
                    \$array[\$group][\$alias][\x27alias\x27] = \$alias;
                    \$array[\$group][\$alias][\x27type\x27]  = \$field[\x27type\x27];
                }
            }
        }

        // make sure each group key is present
        \$groups = [\x27core\x27, \x27social\x27, \x27personal\x27, \x27professional\x27];
        foreach (\$groups as \$g) {
            if (!isset(\$array[\$g])) {
                \$array[\$g] = [];
            }
        }

        return \$array;
    }

    /**
     * Populates custom field values for updating the company.
     */
    public function setFieldValues(Company \$company, array \$data, bool \$overwriteWithBlank = false): void
    {
        // save the field values
        \$fieldValues = \$company->getFields();

        if (empty(\$fieldValues)) {
            // Lead is new or they haven\x27t been populated so let\x27s build the fields now
            if (empty(\$this->fields)) {
                \$this->fields = \$this->leadFieldModel->getEntities(
                    [
                        \x27filter\x27         => [\x27object\x27 => \x27company\x27],
                        \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                        \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
                    ]
                );
                \$this->fields = \$this->organizeFieldsByGroup(\$this->fields);
            }
            \$fieldValues = \$this->fields;
        }

        // update existing values
        foreach (\$fieldValues as &\$groupFields) {
            foreach (\$groupFields as \$alias => &\$field) {
                if (!isset(\$field[\x27value\x27])) {
                    \$field[\x27value\x27] = null;
                }
                // Only update fields that are part of the passed \$data array
                if (array_key_exists(\$alias, \$data)) {
                    \$curValue = \$field[\x27value\x27];
                    \$newValue = \$data[\$alias];

                    if (is_array(\$newValue)) {
                        \$newValue = implode(\x27|\x27, \$newValue);
                    }

                    if (\$curValue !== \$newValue && (strlen((string) \$newValue) > 0 || \$overwriteWithBlank)) {
                        \$field[\x27value\x27] = \$newValue;
                        \$company->addUpdatedField(\$alias, \$newValue, \$curValue);
                    }
                }
            }
        }
        \$company->setFields(\$fieldValues);
    }

    /**
     * Add lead to company.
     *
     * @param array|Company \$companies
     * @param array|Lead    \$lead
     *
     * @throws \\Doctrine\\ORM\\ORMException
     */
    public function addLeadToCompany(\$companies, \$lead): bool
    {
        // Primary company name to be persisted to the lead\x27s contact company field
        \$companyName        = \x27\x27;
        \$companyLeadAdd     = [];
        \$searchForCompanies = [];

        \$dateManipulated = new \\DateTime();

        if (!\$lead instanceof Lead) {
            \$leadId = (is_array(\$lead) && isset(\$lead[\x27id\x27])) ? \$lead[\x27id\x27] : \$lead;
            \$lead   = \$this->em->getReference(Lead::class, \$leadId);
        }

        if (\$companies instanceof Company) {
            \$companyLeadAdd[\$companies->getId()] = \$companies;
            \$companies                           = [\$companies->getId()];
        } elseif (!is_array(\$companies)) {
            \$companies = [\$companies];
        }

        // make sure they are ints
        foreach (\$companies as &\$l) {
            \$l = (int) \$l;

            if (!isset(\$companyLeadAdd[\$l])) {
                \$searchForCompanies[] = \$l;
            }
        }

        if (!empty(\$searchForCompanies)) {
            \$companyEntities = \$this->getEntities([
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27comp.id\x27,
                            \x27expr\x27   => \x27in\x27,
                            \x27value\x27  => \$searchForCompanies,
                        ],
                    ],
                ],
            ]);

            foreach (\$companyEntities as \$company) {
                \$companyLeadAdd[\$company->getId()] = \$company;
            }
        }

        unset(\$companyEntities, \$searchForCompanies);

        \$persistCompany = [];
        \$dispatchEvents = [];
        \$contactAdded   = false;
        foreach (\$companies as \$companyId) {
            if (!isset(\$companyLeadAdd[\$companyId])) {
                // List no longer exists in the DB so continue to the next
                continue;
            }

            \$companyLead = \$this->getCompanyLeadRepository()->findOneBy(
                [
                    \x27lead\x27    => \$lead,
                    \x27company\x27 => \$companyLeadAdd[\$companyId],
                ]
            );

            if (null != \$companyLead) {
                // Detach from Doctrine
                \$this->em->detach(\$companyLead);

                continue;
            }
            \$companyLead = new CompanyLead();
            \$companyLead->setCompany(\$companyLeadAdd[\$companyId]);
            \$companyLead->setLead(\$lead);
            \$companyLead->setDateAdded(\$dateManipulated);
            \$contactAdded     = true;
            \$persistCompany[] = \$companyLead;
            \$dispatchEvents[] = \$companyId;

            if (!\$companyName) {
                // CompanyLeadRepository::saveEntities will set the first company of the batch as primary so
                // use the first company name to ensure they match
                \$companyName = \$companyLeadAdd[\$companyId]->getName();
            }
        }

        if (!empty(\$persistCompany)) {
            \$this->getCompanyLeadRepository()->saveEntities(\$persistCompany);
        }

        if (!empty(\$companyName)) {
            // Set the contact\x27s primary company to the first company added in the batch
            // This must happen before LeadEvents::LEAD_COMPANY_CHANGE to ensure the Lead::getCompany has the correct value
            \$currentCompanyName = \$lead->getCompany();
            if (\$currentCompanyName !== \$companyName) {
                \$lead->addUpdatedField(\x27company\x27, \$companyName)
                    ->setDateModified(new \\DateTime());

                /** @var LeadRepository \$leadRepository */
                \$leadRepository = \$this->em->getRepository(Lead::class);
                \$leadRepository->saveEntity(\$lead);
            }
        }

        if (!empty(\$dispatchEvents) && \$this->dispatcher->hasListeners(LeadEvents::LEAD_COMPANY_CHANGE)) {
            foreach (\$dispatchEvents as \$companyId) {
                \$event = new LeadChangeCompanyEvent(\$lead, \$companyLeadAdd[\$companyId]);
                \$this->dispatcher->dispatch(\$event, LeadEvents::LEAD_COMPANY_CHANGE);

                unset(\$event);
            }
        }

        // Clear CompanyLead entities from Doctrine memory
        \$this->getCompanyLeadRepository()->detachEntities(\$persistCompany);

        return \$contactAdded;
    }

    /**
     * Remove a lead from company.
     *
     * @throws \\Doctrine\\ORM\\ORMException
     */
    public function removeLeadFromCompany(\$companies, \$lead): void
    {
        if (!\$lead instanceof Lead) {
            \$leadId = (is_array(\$lead) && isset(\$lead[\x27id\x27])) ? \$lead[\x27id\x27] : \$lead;
            \$lead   = \$this->em->getReference(Lead::class, \$leadId);
        }

        \$companyLeadRemove = [];
        if (!\$companies instanceof Company) {
            // make sure they are ints
            \$searchForCompanies = [];
            foreach (\$companies as &\$l) {
                \$l                    = (int) \$l;
                \$searchForCompanies[] = \$l;
            }
            if (!empty(\$searchForCompanies)) {
                \$companyEntities = \$this->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27comp.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => \$searchForCompanies,
                                ],
                            ],
                        ],
                    ]
                );

                foreach (\$companyEntities as \$company) {
                    \$companyLeadRemove[\$company->getId()] = \$company;
                }
            }

            unset(\$companyEntities, \$searchForCompanies);
        } else {
            \$companyLeadRemove[\$companies->getId()] = \$companies;

            \$companies = [\$companies->getId()];
        }

        if (!is_array(\$companies)) {
            \$companies = [\$companies];
        }

        \$deleteCompany     = [];
        \$dispatchEvents    = [];
        \$deleteCompanyLead = [];

        \$primaryRemoved = false;
        foreach (\$companies as \$companyId) {
            if (!isset(\$companyLeadRemove[\$companyId])) {
                continue;
            }

            /** @var CompanyLead \$companyLead */
            \$companyLead = \$this->getCompanyLeadRepository()->findOneBy(
                [
                    \x27lead\x27    => \$lead,
                    \x27company\x27 => \$companyLeadRemove[\$companyId],
                ]
            );

            if (null == \$companyLead) {
                // Lead is not part of this list
                continue;
            }

            // Lead was manually added and now manually removed or was not manually added and now being removed
            \$deleteCompanyLead[] = \$companyLead;
            \$dispatchEvents[]    = \$companyId;

            // Update the Lead\x27s primary company name if removed from the primary company
            if (!\$primaryRemoved) {
                \$primaryRemoved = \$companyLead->getPrimary();
            }

            unset(\$companyLead);
        }

        if (!empty(\$deleteCompanyLead)) {
            \$this->getCompanyLeadRepository()->deleteEntities(\$deleteCompanyLead);
        }

        if (\$primaryRemoved) {
            // Set the contact\x27s primary company to a remaining company or empty it out if none are left
            // This must happen before LeadEvents::LEAD_COMPANY_CHANGE to ensure the Lead::getCompany has the correct value
            \$this->updateContactAfterPrimaryCompanyWasRemoved(\$lead);
        }

        // Clear CompanyLead entities from Doctrine memory
        \$this->getCompanyLeadRepository()->detachEntities(\$deleteCompanyLead);

        if (!empty(\$dispatchEvents) && \$this->dispatcher->hasListeners(LeadEvents::LEAD_COMPANY_CHANGE)) {
            foreach (\$dispatchEvents as \$companyId) {
                \$event = new LeadChangeCompanyEvent(\$lead, \$companyLeadRemove[\$companyId], false);
                \$this->dispatcher->dispatch(\$event, LeadEvents::LEAD_COMPANY_CHANGE);

                unset(\$event);
            }
        }

        unset(\$lead, \$deleteCompany, \$companies);
    }

    /**
     * Get a list of companies with names only.
     *
     * @param mixed[]|string \$filter
     *
     * @return string[]
     */
    public function getSimpleLookupResults(string \$type, array|string \$filter = \x27\x27, int \$limit = 10, int \$start = 0, ?string \$exclude = \x27\x27): array
    {
        \$valueColumn = \x27id\x27;
        if (!in_array(\$type, [\x27companyfield\x27, \x27lead.company\x27])) {
            return [];
        }
        if (\x27lead.company\x27 === \$type) {
            \$column    = \x27companyname\x27;
            \$filterVal = \$filter;
        } else {
            if (is_array(\$filter)) {
                \$column    = \$filter[0];
                \$filterVal = \$filter[1];
            } else {
                \$column = \$filter;
            }
        }

        \$expr      = new ExpressionBuilder(\$this->em->getConnection());
        \$composite = \$expr->and(\$expr->like(\"comp.\$column\", \x27:filterVar\x27));

        // Exclude company if \$exclude is provided
        if (\x27\x27 !== \$exclude) {
            \$composite = \$expr->and(
                \$composite,
                \$expr->neq(\x27comp.id\x27, \$exclude)
            );
        }

        // Validate owner permissions
        if (!\$this->security->isGranted(\x27lead:leads:viewother\x27)) {
            \$composite->with(
                \$expr->or(
                    \$expr->and(
                        \$expr->isNull(\x27comp.owner_id\x27),
                        \$expr->eq(\x27comp.created_by\x27, (int) \$this->userHelper->getUser()->getId())
                    ),
                    \$expr->eq(\x27comp.owner_id\x27, (int) \$this->userHelper->getUser()->getId())
                )
            );
        }

        return \$this->getRepository()->getAjaxSimpleList(\$composite, [\x27filterVar\x27 => \$filterVal.\x27%\x27], \$column, \$valueColumn);
    }

    /**
     * Get list of entities for autopopulate fields.
     *
     * @param string                   \$type
     * @param string|array<int,string> \$filter
     * @param int                      \$limit
     * @param int                      \$start
     * @param array<string, mixed>     \$options
     *
     * @return array<mixed>
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, array \$options = []): array
    {
        \$results = [];
        switch (\$type) {
            case \x27companyfield\x27:
            case \x27lead.company\x27:
                if (\x27lead.company\x27 === \$type) {
                    \$column    = \x27companyname\x27;
                    \$filterVal = \$filter;
                } else {
                    if (is_array(\$filter)) {
                        \$column    = \$filter[0];
                        \$filterVal = \$filter[1];
                    } else {
                        \$column = \$filter;
                    }
                }

                \$expr      = new ExpressionBuilder(\$this->em->getConnection());
                \$composite = \$expr->and(\$expr->like(\"comp.\$column\", \x27:filterVar\x27));

                // Validate owner permissions
                if (!\$this->security->isGranted(\x27lead:leads:viewother\x27)) {
                    \$composite->with(
                        \$expr->or(
                            \$expr->and(
                                \$expr->isNull(\x27comp.owner_id\x27),
                                \$expr->eq(\x27comp.created_by\x27, (int) \$this->userHelper->getUser()->getId())
                            ),
                            \$expr->eq(\x27comp.owner_id\x27, (int) \$this->userHelper->getUser()->getId())
                        )
                    );
                }

                \$results = \$this->getRepository()->getAjaxSimpleList(
                    \$composite,
                    [\x27filterVar\x27 => \$filterVal.\x27%\x27],
                    \$column,
                    \x27id\x27,
                    \$limit,
                    \$start
                );

                break;
        }

        return \$results;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Company) {
            throw new MethodNotAllowedHttpException([\x27Email\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = LeadEvents::COMPANY_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = LeadEvents::COMPANY_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = LeadEvents::COMPANY_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = LeadEvents::COMPANY_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new CompanyEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Company Merge function, will merge \$mainCompany with \$secCompany -  empty records from main company will be
     * filled with secondary then secondary will be deleted.
     *
     * @return mixed
     */
    public function companyMerge(\$mainCompany, \$secCompany)
    {
        \$this->logger->debug(\x27COMPANY: Merging companies\x27);

        \$mainCompanyId = \$mainCompany->getId();
        \$secCompanyId  = \$secCompany->getId();

        // if they are the same lead, then just return one
        if (\$mainCompanyId === \$secCompanyId) {
            return \$mainCompany;
        }
        // merge fields
        \$mergeSecFields    = \$secCompany->getFields();
        \$mainCompanyFields = \$mainCompany->getFields();
        foreach (\$mergeSecFields as \$group => \$groupFields) {
            foreach (\$groupFields as \$alias => \$details) {
                // fill in empty main company fields with secondary company fields
                if (empty(\$mainCompanyFields[\$group][\$alias][\x27value\x27]) && !empty(\$details[\x27value\x27])) {
                    \$mainCompany->addUpdatedField(\$alias, \$details[\x27value\x27]);
                    \$this->logger->debug(\x27Company: Updated \x27.\$alias.\x27 = \x27.\$details[\x27value\x27]);
                }
            }
        }

        // merge owner
        \$mainCompanyOwner = \$mainCompany->getOwner();
        \$secCompanyOwner  = \$secCompany->getOwner();

        if (null === \$mainCompanyOwner && null !== \$secCompanyOwner) {
            \$mainCompany->setOwner(\$secCompanyOwner);
        }

        // move all leads from secondary company to main company
        \$companyLeadRepo = \$this->getCompanyLeadRepository();
        \$secCompanyLeads = \$companyLeadRepo->getCompanyLeads(\$secCompanyId);

        foreach (\$secCompanyLeads as \$lead) {
            \$this->addLeadToCompany(\$mainCompany->getId(), \$lead[\x27lead_id\x27]);
        }

        \$event = new CompanyMergeEvent(\$mainCompany, \$secCompany);
        \$this->dispatcher->dispatch(\$event, LeadEvents::COMPANY_PRE_MERGE);

        // save the updated company
        \$this->saveEntity(\$mainCompany, false);

        \$this->dispatcher->dispatch(\$event, LeadEvents::COMPANY_POST_MERGE);

        // delete the old company
        \$this->deleteEntity(\$secCompany);

        // return the merged company
        return \$mainCompany;
    }

    /**
     * @return array
     */
    public function fetchCompanyFields()
    {
        if (empty(\$this->companyFields)) {
            \$this->companyFields = \$this->leadFieldModel->getEntities(
                [
                    \x27filter\x27 => [
                        \x27force\x27 => [
                            [
                                \x27column\x27 => \x27f.isPublished\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => true,
                            ],
                            [
                                \x27column\x27 => \x27f.object\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \x27company\x27,
                            ],
                        ],
                    ],
                    \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                    \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
                ]
            );
        }

        return \$this->companyFields;
    }

    public function extractCompanyDataFromImport(array &\$mappedFields, array &\$data): array
    {
        \$companyData    = [];
        \$companyFields  = [];
        \$internalFields = \$this->fetchCompanyFields();

        if (!isset(\$mappedFields[\x27companyname\x27]) && isset(\$mappedFields[\x27company\x27])) {
            \$mappedFields[\x27companyname\x27] = \$mappedFields[\x27company\x27];

            unset(\$mappedFields[\x27company\x27]);
        }

        foreach (\$mappedFields as \$mauticField => \$importField) {
            foreach (\$internalFields as \$entityField) {
                if (\$entityField[\x27alias\x27] === \$mauticField) {
                    \$companyData[\$importField]   = \$data[\$importField];
                    \$companyFields[\$mauticField] = \$importField;
                    unset(\$data[\$importField]);
                    unset(\$mappedFields[\$mauticField]);
                    break;
                }
            }
        }

        return [\$companyFields, \$companyData];
    }

    /**
     * @param array<string>   \$fields
     * @param array<mixed>    \$data
     * @param int|string|null \$owner
     */
    public function import(array \$fields, array \$data, \$owner = null, bool \$skipIfExists = false): bool
    {
        \$company = \$this->importCompany(\$fields, \$data, \$owner, false, \$skipIfExists);

        if (null === \$company) {
            throw new \\Exception(\$this->translator->trans(\x27mautic.lead.import.unique_field_not_exist\x27, [], \x27flashes\x27));
        }

        \$merged = !\$company->isNew();

        \$this->saveEntity(\$company);

        return \$merged;
    }

    /**
     * @param array \$fields
     * @param array \$data
     *
     * @return Company|null
     *
     * @throws \\Exception
     */
    public function importCompany(\$fields, \$data, \$owner = null, \$persist = true, \$skipIfExists = false)
    {
        try {
            \$duplicateCompanies = \$this->companyDeduper->checkForDuplicateCompanies(\$this->getFieldData(\$fields, \$data));
        } catch (UniqueFieldNotFoundException) {
            return null;
        }

        \$company = !empty(\$duplicateCompanies) ? \$duplicateCompanies[0] : new Company();
        \\assert(\$company instanceof Company);

        if (!\$company->isNew() && !\$this->existDataForUpdate(\$fields, \$data)) {
            return \$company;
        }

        if (\$company->isNew()) {
            \$granted = \$this->security->isGranted(\x27lead:leads:create\x27);
        } else {
            \$granted = \$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$company->getPermissionUser()
            );
        }

        if (!\$granted) {
            throw new \\Exception(\$this->translator->trans(\x27mautic.lead.import.error.unauthorized\x27, [\x27%username%\x27 => \$this->userHelper->getUser()->getUsername()]));
        }

        if (!empty(\$fields[\x27dateAdded\x27]) && !empty(\$data[\$fields[\x27dateAdded\x27]])) {
            \$dateAdded = new DateTimeHelper(\$data[\$fields[\x27dateAdded\x27]]);
            \$company->setDateAdded(\$dateAdded->getUtcDateTime());
        }
        unset(\$fields[\x27dateAdded\x27]);

        if (!empty(\$fields[\x27dateModified\x27]) && !empty(\$data[\$fields[\x27dateModified\x27]])) {
            \$dateModified = new DateTimeHelper(\$data[\$fields[\x27dateModified\x27]]);
            \$company->setDateModified(\$dateModified->getUtcDateTime());
        }
        unset(\$fields[\x27dateModified\x27]);

        if (!empty(\$fields[\x27createdByUser\x27]) && !empty(\$data[\$fields[\x27createdByUser\x27]])) {
            \$userRepo      = \$this->em->getRepository(User::class);
            \$createdByUser = \$userRepo->findByIdentifier(\$data[\$fields[\x27createdByUser\x27]]);
            if (null !== \$createdByUser) {
                \$company->setCreatedBy(\$createdByUser);
            }
        }
        unset(\$fields[\x27createdByUser\x27]);

        if (!empty(\$fields[\x27modifiedByUser\x27]) && !empty(\$data[\$fields[\x27modifiedByUser\x27]])) {
            \$userRepo       = \$this->em->getRepository(User::class);
            \$modifiedByUser = \$userRepo->findByIdentifier(\$data[\$fields[\x27modifiedByUser\x27]]);
            if (null !== \$modifiedByUser) {
                \$company->setModifiedBy(\$modifiedByUser);
            }
        }
        unset(\$fields[\x27modifiedByUser\x27]);

        if (null !== \$owner) {
            \$company->setOwner(\$this->em->getReference(User::class, \$owner));
        }

        \$fieldData = \$this->getFieldData(\$fields, \$data);

        \$fieldErrors = [];

        foreach (\$this->fetchCompanyFields() as \$entityField) {
            // Skip If value already exists
            if (\$skipIfExists && !\$company->isNew() && !empty(\$company->getProfileFields()[\$entityField[\x27alias\x27]])) {
                unset(\$fieldData[\$entityField[\x27alias\x27]]);
                continue;
            }

            if (isset(\$fieldData[\$entityField[\x27alias\x27]])) {
                \$fieldData = \$this->getCleanedFieldData(\$entityField, \$fieldData);

                if (\x27NULL\x27 === \$fieldData[\$entityField[\x27alias\x27]]) {
                    \$fieldData[\$entityField[\x27alias\x27]] = null;

                    continue;
                }

                try {
                    \$this->cleanFields(\$fieldData, \$entityField);
                } catch (\\Exception \$exception) {
                    \$fieldErrors[] = \$entityField[\x27alias\x27].\x27: \x27.\$exception->getMessage();
                }

                // Skip if the value is in the CSV row
                continue;
            } elseif (\$company->isNew() && \$entityField[\x27defaultValue\x27]) {
                // Fill in the default value if any
                \$fieldData[\$entityField[\x27alias\x27]] = (\x27multiselect\x27 === \$entityField[\x27type\x27]) ? [\$entityField[\x27defaultValue\x27]] : \$entityField[\x27defaultValue\x27];
            }
        }

        if (\$fieldErrors) {
            \$fieldErrors = implode(\"\\n\", \$fieldErrors);

            throw new \\Exception(\$fieldErrors);
        }

        // All clear
        foreach (\$fieldData as \$field => \$value) {
            \$company->addUpdatedField(\$field, \$value);
        }

        if (\$persist) {
            \$this->saveEntity(\$company);
        }

        return \$company;
    }

    /**
     * @return mixed[]
     */
    public function checkForDuplicateCompanies(array \$queryFields): array
    {
        return \$this->companyDeduper->checkForDuplicateCompanies(\$queryFields);
    }

    /**
     * @param array \$fields
     * @param array \$data
     */
    protected function getFieldData(\$fields, \$data): array
    {
        // Set profile data using the form so that values are validated
        \$fieldData = [];
        foreach (\$fields as \$importField => \$entityField) {
            // Prevent overwriting existing data with empty data
            if (array_key_exists(\$importField, \$data) && !is_null(\$data[\$importField]) && \x27\x27 != \$data[\$importField]) {
                \$fieldData[\$entityField] = \$data[\$importField];
            }
        }

        return \$fieldData;
    }

    private function updateContactAfterPrimaryCompanyWasRemoved(Lead \$lead): void
    {
        \$primaryCompanyName = \x27\x27;
        \$companyLead        = null;
        \$newPrimaryCompany  = null;

        // Find another company to make primary if applicable
        \$leadCompanies = \$this->getCompanyLeadRepository()->getCompaniesByLeadId(\$lead->getId());
        if (count(\$leadCompanies)) {
            \$newPrimaryArray   = reset(\$leadCompanies);
            \$newPrimaryCompany = \$this->em->getReference(Company::class, \$newPrimaryArray[\x27company_id\x27]);

            /** @var CompanyLead \$companyLead */
            \$companyLead = \$this->getCompanyLeadRepository()->findOneBy(
                [
                    \x27lead\x27    => \$lead,
                    \x27company\x27 => \$newPrimaryCompany,
                ]
            );

            \$companyLead->setPrimary(true);
            \$this->getCompanyLeadRepository()->saveEntity(\$companyLead);

            \$primaryCompanyName = \$newPrimaryArray[\x27companyname\x27];
        }

        \$lead->addUpdatedField(\x27company\x27, \$primaryCompanyName)
            ->setDateModified(new \\DateTime());
        \$this->em->getRepository(Lead::class)->saveEntity(\$lead);

        if (null !== \$newPrimaryCompany) {
            \$this->getCompanyLeadRepository()->detachEntity(\$newPrimaryCompany);
        }

        if (null !== \$companyLead) {
            \$this->getCompanyLeadRepository()->detachEntity(\$companyLead);
        }
    }

    /**
     * @param mixed[] \$fields
     * @param mixed[] \$data
     */
    private function existDataForUpdate(array \$fields, array \$data): bool
    {
        \$updateData = \$this->getFieldData(\$fields, \$data);
        \$uniqueData = \$this->companyDeduper->getUniqueData(\$updateData);

        return (bool) array_diff_assoc(\$updateData, \$uniqueData);
    }

    /**
     * @param array<mixed> \$fieldData
     *
     * @return array<mixed>
     */
    private function getCleanedFieldData(mixed \$entityField, array \$fieldData): array
    {
        \$fieldData[\$entityField[\x27alias\x27]] = InputHelper::_(
            \$fieldData[\$entityField[\x27alias\x27]],
            \x27html\x27 === \$entityField[\x27type\x27] ? \x27html\x27 : \x27string\x27
        );

        return \$fieldData;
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
        return "@bundles/LeadBundle/Model/CompanyModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/CompanyModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/CompanyModel.php");
    }
}
