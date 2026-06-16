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

/* @bundles/LeadBundle/Entity/LeadCategoryRepository.php */
class __TwigTemplate_6ee6949625bbafd0c5e1a100b69bc088 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Doctrine\\Common\\Collections\\Criteria;
use Doctrine\\DBAL\\ArrayParameterType;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<LeadCategory>
 */
class LeadCategoryRepository extends CommonRepository
{
    /**
     * @return array<mixed, array<string, mixed>>
     */
    public function getLeadCategories(Lead \$lead): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27lc.id, lc.category_id, lc.date_added, lc.manually_added, lc.manually_removed, c.alias, c.title\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_categories\x27, \x27lc\x27)
            ->join(\x27lc\x27, MAUTIC_TABLE_PREFIX.\x27categories\x27, \x27c\x27, \x27c.id = lc.category_id\x27)
            ->where(\x27lc.lead_id = :lead\x27)
            ->andWhere(\x27lc.manually_removed = 0\x27)
            ->setParameter(\x27lead\x27, \$lead->getId());

        \$results = \$q->executeQuery()
            ->fetchAllAssociative();

        \$categories = [];
        foreach (\$results as \$category) {
            \$categories[\$category[\x27category_id\x27]] = \$category;
        }

        return \$categories;
    }

    /**
     * @return mixed[]
     */
    public function getUnsubscribedLeadCategories(Lead \$lead): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27lc.id, lc.category_id, lc.date_added, lc.manually_added, lc.manually_removed, c.alias, c.title\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_categories\x27, \x27lc\x27)
            ->join(\x27lc\x27, MAUTIC_TABLE_PREFIX.\x27categories\x27, \x27c\x27, \x27c.id = lc.category_id\x27)
            ->where(\x27lc.lead_id = :lead\x27)
            ->andWhere(\x27lc.manually_removed = 1\x27)
            ->setParameter(\x27lead\x27, \$lead->getId());

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$categories = [];
        foreach (\$results as \$category) {
            \$categories[\$category[\x27category_id\x27]] = \$category;
        }

        return \$categories;
    }

    /**
     * @param string[] \$types
     *
     * @return array<int, int>
     */
    public function getSubscribedAndNewCategoryIds(Lead \$lead, array \$types): array
    {
        \$criteria = Criteria::create()
            ->andWhere(Criteria::expr()->eq(\x27manuallyRemoved\x27, 1));

        return \$this->getLeadCategoriesMapping(\$lead, \$types, \$criteria);
    }

    /**
     * @param string[] \$types
     *
     * @return array<int, int>
     */
    public function getNonAssociatedCategoryIdsForAContact(Lead \$lead, array \$types): array
    {
        return \$this->getLeadCategoriesMapping(\$lead, \$types);
    }

    /**
     * @param string[] \$types
     *
     * @return array<int, int>
     */
    private function getLeadCategoriesMapping(Lead \$lead, array \$types, ?Criteria \$criteria = null): array
    {
        \$parentQ = \$this->getEntityManager()->getRepository(Category::class)->createQueryBuilder(\x27c\x27);
        \$parentQ->select(\x27c.id\x27);
        \$parentQ->where(\x27c.isPublished = :isPublished\x27);
        \$parentQ->setParameter(\x27isPublished\x27, 1);
        \$parentQ->andWhere(\$parentQ->expr()->in(\x27c.bundle\x27, \x27:bundles\x27));
        \$parentQ->setParameter(\x27bundles\x27, \$types, ArrayParameterType::STRING);

        // Get the category ids for particular lead
        \$subQ = \$this->getEntityManager()->getRepository(LeadCategory::class)->createQueryBuilder(\x27lc\x27);
        \$subQ->select(\x27IDENTITY(lc.category)\x27);
        \$subQ->where(\$subQ->expr()->eq(\x27lc.lead\x27, \x27:leadId\x27));
        \$subQ->setParameter(\x27leadId\x27, \$lead->getId());

        if (\$criteria) {
            \$subQ->addCriteria(\$criteria);
        }

        // Add sub-query
        \$parentQ->andWhere(\$parentQ->expr()->notIn(\x27c.id\x27, \$subQ->getDQL()));

        // Add sub-query parameter.
        foreach (\$subQ->getParameters() as \$parameter) {
            \$parentQ->setParameter(\$parameter->getName(), \$parameter->getValue(), \$parameter->getType());
        }

        \$leadCategories = \$parentQ->getQuery()->getResult();

        \$leadCategoryList = [];
        foreach (\$leadCategories as \$category) {
            \$id = (int) \$category[\x27id\x27];

            \$leadCategoryList[\$id] = \$id;
        }

        return \$leadCategoryList;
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
        return "@bundles/LeadBundle/Entity/LeadCategoryRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadCategoryRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadCategoryRepository.php");
    }
}
