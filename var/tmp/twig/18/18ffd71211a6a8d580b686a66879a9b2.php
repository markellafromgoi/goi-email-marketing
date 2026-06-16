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

/* @bundles/LeadBundle/Entity/CompanyLeadRepository.php */
class __TwigTemplate_41eab9f3c1cf65b3e12876c13da41f05 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Exception\\PrimaryCompanyNotFoundException;

/**
 * @extends CommonRepository<CompanyLead>
 */
class CompanyLeadRepository extends CommonRepository
{
    public const DELETE_BATCH_SIZE = 1000;

    /**
     * @param CompanyLead[] \$entities
     */
    public function saveEntities(\$entities, \$new = true): void
    {
        // Get a list of contacts and set primary to 0
        if (\$new) {
            \$contacts  = [];
            \$contactId = null;
            foreach (\$entities as \$entity) {
                \$contactId = \$entity->getLead()->getId();
                if (!isset(\$contacts[\$contactId])) {
                    // Set one company from the batch as as primary
                    \$entity->setPrimary(true);
                }

                \$contacts[\$contactId] = \$contactId;
            }

            if (\$contactId) {
                // Only one company should be set as primary so reset all in order to let the entity update the one
                \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
                    ->update(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27)
                    ->set(\x27is_primary\x27, 0);

                \$qb->where(
                    \$qb->expr()->in(\x27lead_id\x27, \$contacts)
                )->executeStatement();
            }
        }

        parent::saveEntities(\$entities);
    }

    /**
     * Get companies by leadId.
     */
    public function getCompaniesByLeadId(\$leadId, \$companyId = null, ?bool \$onlyPrimary = null): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27cl.company_id, cl.date_added as date_associated, cl.is_primary, comp.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
            ->join(\x27cl\x27, MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27, \x27comp.id = cl.company_id\x27)
        ->where(\x27cl.lead_id = :leadId\x27)
        ->setParameter(\x27leadId\x27, \$leadId);

        if (\$companyId) {
            \$q->andWhere(
                \$q->expr()->eq(\x27cl.company_id\x27, \x27:companyId\x27)
            )->setParameter(\x27companyId\x27, \$companyId);
        }

        if (\$onlyPrimary) {
            \$q->andWhere(
                \$q->expr()->eq(\x27cl.is_primary\x27, true)
            );
        }

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return mixed[]
     *
     * @throws PrimaryCompanyNotFoundException
     */
    public function getPrimaryCompanyByLeadId(int \$leadId): array
    {
        \$companies = \$this->getCompaniesByLeadId(\$leadId);
        foreach (\$companies as \$company) {
            if (\$company[\x27is_primary\x27]) {
                return \$company;
            }
        }

        throw new PrimaryCompanyNotFoundException();
    }

    /**
     * @return string[]
     */
    public function getCompanyIdsByLeadId(string \$leadId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27cl.company_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
            ->where(\x27cl.lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$leadId);

        return array_map(
            fn (array \$company) => (string) \$company[\x27company_id\x27],
            \$q->executeQuery()->fetchAllAssociative()
        );
    }

    /**
     * @param int \$companyId
     */
    public function getCompanyLeads(\$companyId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27cl.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27);

        \$q->where(\$q->expr()->eq(\x27cl.company_id\x27, \x27:company\x27))
            ->setParameter(\x27company\x27, \$companyId);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return array
     */
    public function getLatestCompanyForLead(\$leadId)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27cl.company_id, comp.companyname, comp.companycity, comp.companycountry\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
            ->join(\x27cl\x27, MAUTIC_TABLE_PREFIX.\x27companies\x27, \x27comp\x27, \x27comp.id = cl.company_id\x27)
            ->where(\x27cl.lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, \$leadId);
        \$q->orderBy(\x27cl.date_added\x27, \x27DESC\x27);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        return !empty(\$result) ? \$result[0] : [];
    }

    /**
     * @return mixed[]
     */
    public function getCompanyLeadEntity(\$leadId, \$companyId): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$qb->select(\x27cl.is_primary, cl.lead_id, cl.company_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
            ->where(
                \$qb->expr()->eq(\x27cl.lead_id\x27, \x27:leadId\x27),
                \$qb->expr()->eq(\x27cl.company_id\x27, \x27:companyId\x27)
            )->setParameter(\x27leadId\x27, \$leadId)
            ->setParameter(\x27companyId\x27, \$companyId);

        return \$qb->executeQuery()->fetchAllAssociative();
    }

    /**
     * @return mixed
     */
    public function getEntitiesByLead(Lead \$lead)
    {
        \$qb = \$this->getEntityManager()->createQueryBuilder();
        \$qb->select(\x27cl\x27)
            ->from(CompanyLead::class, \x27cl\x27)
            ->where(
                \$qb->expr()->eq(\x27cl.lead\x27, \x27:lead\x27)
            )->setParameter(\x27lead\x27, \$lead);

        return \$qb->getQuery()->execute();
    }

    /**
     * Updates leads company name If company name changed and company is primary.
     */
    public function updateLeadsPrimaryCompanyName(Company \$company): void
    {
        if (\$company->isNew() || empty(\$company->getChanges()[\x27fields\x27][\x27companyname\x27])) {
            return;
        }
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->select(\x27cl.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27);
        \$q->where(\$q->expr()->eq(\x27cl.company_id\x27, \x27:companyId\x27))
            ->setParameter(\x27companyId\x27, \$company->getId())
            ->andWhere(\x27cl.is_primary = 1\x27);
        \$leadIds = \$q->executeQuery()->fetchOne();
        if (!empty(\$leadIds)) {
            \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->update(MAUTIC_TABLE_PREFIX.\x27leads\x27)
            ->set(\x27company\x27, \x27:company\x27)
            ->setParameter(\x27company\x27, \$company->getName())
            ->where(
                \$q->expr()->in(\x27id\x27, \$leadIds)
            )->executeStatement();
        }
    }

    public function removeContactPrimaryCompany(int \$leadId): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->delete(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27);
        \$qb->where(
            \$qb->expr()->eq(\x27lead_id\x27, \$leadId)
        )->andWhere(
            \$qb->expr()->eq(\x27is_primary\x27, 1)
        )->executeStatement();
    }

    public function removeAllSecondaryCompanies(): void
    {
        \$conn = \$this->getEntityManager()->getConnection();
        do {
            \$sql = \x27DELETE FROM \x27.MAUTIC_TABLE_PREFIX.\x27companies_leads WHERE is_primary = 0 LIMIT \x27.self::DELETE_BATCH_SIZE;
            \$row = \$conn->executeStatement(\$sql);
        } while (\$row);
    }

    public function removeContactSecondaryCompanies(int \$leadId): void
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->delete(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27);
        \$qb->where(
            \$qb->expr()->eq(\x27lead_id\x27, \$leadId)
        )->andWhere(
            \$qb->expr()->eq(\x27is_primary\x27, 0)
        )->executeStatement();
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
        return "@bundles/LeadBundle/Entity/CompanyLeadRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/CompanyLeadRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/CompanyLeadRepository.php");
    }
}
