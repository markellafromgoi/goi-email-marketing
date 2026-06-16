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

/* @bundles/ChannelBundle/Entity/MessageRepository.php */
class __TwigTemplate_63a3d203b234c47e8190e1fdae15b271 extends Template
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

namespace Mautic\\ChannelBundle\\Entity;

use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Message>
 */
class MessageRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    /**
     * @return \\Doctrine\\ORM\\Tools\\Pagination\\Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$qb = \$this->createQueryBuilder(\$this->getTableAlias());
        // Because of this inner join pagination is not working properly. Removing this doesn\x27t seem to break any feature.
        // \$qb->join(Channel::class, \x27channel\x27, \x27WITH\x27, \x27channel.message = \x27.\$this->getTableAlias().\x27.id\x27);
        \$qb->leftJoin(Category::class, \x27cat\x27, \x27WITH\x27, \x27cat.id = \x27.\$this->getTableAlias().\x27.category\x27);
        \$qb->groupBy(\$this->getTableAlias().\x27.id\x27);

        \$args[\x27qb\x27] = \$qb;

        return parent::getEntities(\$args);
    }

    public function getTableAlias(): string
    {
        return \x27m\x27;
    }

    /**
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     *
     * @return array
     */
    public function getMessageList(\$search = \x27\x27, \$limit = 10, \$start = 0)
    {
        \$alias = \$this->getTableAlias();
        \$q     = \$this->createQueryBuilder(\$this->getTableAlias());
        \$q->select(\x27partial \x27.\$alias.\x27.{id, name, description}\x27);

        if (!empty(\$search)) {
            if (is_array(\$search)) {
                \$search = array_map(\x27intval\x27, \$search);
                \$q->andWhere(\$q->expr()->in(\$alias.\x27.id\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \$search);
            } else {
                \$q->andWhere(\$q->expr()->like(\$alias.\x27.name\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \"%{\$search}%\");
            }
        }
        \$q->andWhere(\$q->expr()->eq(\$alias.\x27.isPublished\x27, true));

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    public function getMessageChannels(\$messageId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27message_channels\x27, \x27mc\x27)
            ->select(\x27id, channel, channel_id, properties\x27)
            ->where(\$q->expr()->eq(\x27message_id\x27, \x27:messageId\x27))
            ->setParameter(\x27messageId\x27, \$messageId)
            ->andWhere(\$q->expr()->eq(\x27is_enabled\x27, true));

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$channels = [];
        foreach (\$results as \$result) {
            \$result[\x27properties\x27]         = json_decode(\$result[\x27properties\x27], true);
            \$channels[\$result[\x27channel\x27]] = \$result;
        }

        return \$channels;
    }

    /**
     * @return array
     */
    public function getChannelMessageByChannelId(\$channelId)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27message_channels\x27, \x27mc\x27)
            ->select(\x27id, channel, channel_id, properties, message_id\x27)
            ->where(\$q->expr()->eq(\x27id\x27, \x27:channelId\x27))
            ->setParameter(\x27channelId\x27, \$channelId)
            ->andWhere(\$q->expr()->eq(\x27is_enabled\x27, true));

        return \$q->executeQuery()->fetchAssociative();
    }

    /**
     * @param object \$filter
     *
     * @return mixed[]
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        return match (\$filter->command) {
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27),
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27) => \$this->handleProjectFilter(
                \$this->_em->getConnection()->createQueryBuilder(),
                \x27message_id\x27,
                \x27message_projects_xref\x27,
                \$this->getTableAlias(),
                \$filter->string,
                \$filter->not
            ),
            default => \$this->addStandardSearchCommandWhereClause(\$q, \$filter),
        };
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        return array_merge([
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.core.searchcommand.isuncategorized\x27,
            \x27mautic.project.searchcommand.name\x27,
        ], parent::getSearchCommands());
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
        return "@bundles/ChannelBundle/Entity/MessageRepository.php";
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
        return new Source("", "@bundles/ChannelBundle/Entity/MessageRepository.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Entity/MessageRepository.php");
    }
}
