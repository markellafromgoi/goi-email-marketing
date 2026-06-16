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

/* @bundles/LeadBundle/Entity/TagRepository.php */
class __TwigTemplate_6fe0b5c08a14bacb363e51c977a2afcb extends Template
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

use Doctrine\\DBAL\\ArrayParameterType;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Tag>
 */
class TagRepository extends CommonRepository
{
    /**
     * Delete orphan tags that are not associated with any lead.
     */
    public function deleteOrphans(): void
    {
        \$qb       = \$this->_em->getConnection()->createQueryBuilder();
        \$havingQb = \$this->_em->getConnection()->createQueryBuilder();

        \$havingQb->select(\x27count(x.lead_id) as the_count\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_tags_xref\x27, \x27x\x27)
            ->where(\x27x.tag_id = t.id\x27);

        \$qb->select(\x27t.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_tags\x27, \x27t\x27)
            ->having(sprintf(\x27(%s)\x27, \$havingQb->getSQL()).\x27 = 0\x27);
        \$delete = \$qb->executeQuery()->fetchAssociative();

        if (count(\$delete)) {
            \$qb->resetQueryParts();
            \$qb->delete(MAUTIC_TABLE_PREFIX.\x27lead_tags\x27)
                ->where(
                    \$qb->expr()->in(\x27id\x27, \$delete)
                )
                ->executeStatement();
        }
    }

    /**
     * Get tag entities by name.
     *
     * @param string[] \$tags
     *
     * @return Tag[]
     */
    public function getTagsByName(array \$tags): array
    {
        if (empty(\$tags)) {
            return [];
        }

        \$tags = \$this->removeMinusFromTags(\$tags);
        \$qb   = \$this->createQueryBuilder(\x27t\x27, \x27t.tag\x27);

        if (\$tags) {
            \$qb->where(
                \$qb->expr()->in(\x27t.tag\x27, \x27:tags\x27)
            )
                ->setParameter(\x27tags\x27, \$tags);
        }

        return \$qb->getQuery()->getResult();
    }

    /**
     * Goes through each element in the array expecting it to be a tag label and removes the \x27-\x27 character infront of it.
     * The minus character is used to identify that the tag should be removed.
     */
    public function removeMinusFromTags(array \$tags): array
    {
        return array_map(fn (\$val) => (str_starts_with(\$val, \x27-\x27)) ? substr(\$val, 1) : \$val, \$tags);
    }

    /**
     * Check Lead tags by Ids.
     */
    public function checkLeadByTags(Lead \$lead, \$tags): bool
    {
        if (empty(\$tags)) {
            return false;
        }

        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27l.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
            ->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_tags_xref\x27, \x27x\x27, \x27l.id = x.lead_id\x27)
            ->join(\x27l\x27, MAUTIC_TABLE_PREFIX.\x27lead_tags\x27, \x27t\x27, \x27x.tag_id = t.id\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->in(\x27t.tag\x27, \x27:tags\x27),
                    \$q->expr()->eq(\x27l.id\x27, \x27:leadId\x27)
                )
            )
            ->setParameter(\x27tags\x27, \$tags, ArrayParameterType::STRING)
            ->setParameter(\x27leadId\x27, \$lead->getId());

        return (bool) \$q->executeQuery()->fetchOne();
    }

    /**
     * @param string \$name
     *
     * @return Tag
     */
    public function getTagByNameOrCreateNewOne(\$name)
    {
        \$tag = new Tag(\$name, true);

        /** @var Tag|null \$existingTag */
        \$existingTag = \$this->findOneBy(
            [
                \x27tag\x27 => \$tag->getTag(),
            ]
        );

        return \$existingTag ?? \$tag;
    }

    /**
     * Add tags to leads.
     *
     * @param array<int> \$leadIds
     * @param array<int> \$tagIds
     *
     * @return array<mixed>
     */
    public function addTagsToLeads(array \$leadIds, array \$tagIds): array
    {
        return \$this->updateTagsInLeads(\$leadIds, \$tagIds);
    }

    /**
     * Update tags in leads.
     *
     * @param array<int> \$leadIds
     * @param array<int> \$tagIds
     *
     * @return array<mixed>
     */
    public function updateTagsInLeads(array \$leadIds, array \$tagIds, string \$addOrRemove = \x27add\x27): array
    {
        \$result = [];

        if (empty(\$leadIds) || empty(\$tagIds)) {
            return \$result;
        }

        \$tags = \$this->getTagById(\$tagIds);

        if (empty(\$tags)) {
            return \$result;
        }

        foreach (\$leadIds as \$leadId) {
            \$lead = \$this->_em->find(Lead::class, \$leadId);
            foreach (\$tags as \$tag) {
                if (\x27add\x27 === \$addOrRemove) {
                    \$lead->addTag(\$tag);
                } else {
                    \$lead->removeTag(\$tag);
                }
                \$result[\$leadId][\$tag->getId()] = true;
            }
            \$this->_em->persist(\$lead);
            \$this->_em->flush();
        }

        return \$result;
    }

    /**
     * Remove tags from leads.
     *
     * @param array<int> \$leadIds
     * @param array<int> \$tagIds
     *
     * @return array<mixed>
     */
    public function removeTagsFromLeads(array \$leadIds, array \$tagIds): array
    {
        return \$this->updateTagsInLeads(\$leadIds, \$tagIds, \x27remove\x27);
    }

    /**
     * Get tags by Id.
     *
     * @param array<int>|int \$tagIds
     *
     * @return array<mixed>
     */
    public function getTagById(array|int \$tagIds): array
    {
        if (empty(\$tagIds)) {
            return [];
        }

        if (!is_array(\$tagIds)) {
            \$tagIds = [\$tagIds];
        }

        \$qb         = \$this->_em->getConnection()->createQueryBuilder();
        \$tagsIdName = \$qb->select(\x27lt.id,lt.tag\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_tags\x27, \x27lt\x27)
            ->where(\x27lt.id IN (:tag)\x27)
            ->setParameter(\x27tag\x27, \$tagIds, ArrayParameterType::INTEGER)
            ->executeQuery()->fetchAllKeyValue();

        if (empty(\$tagsIdName)) {
            return [];
        }

        return \$this->getTagsByName(\$tagsIdName);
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
        return "@bundles/LeadBundle/Entity/TagRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/TagRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/TagRepository.php");
    }
}
