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

/* @bundles/EmailBundle/Entity/EmailReplyRepository.php */
class __TwigTemplate_5e7d417e643f8e7e98f97ce855c87905 extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\TimelineTrait;

/**
 * @extends CommonRepository<EmailReply>
 */
final class EmailReplyRepository extends CommonRepository implements EmailReplyRepositoryInterface
{
    use TimelineTrait;

    /**
     * @param int|Lead|null \$leadId
     *
     * @return array
     */
    public function getByLeadIdForTimeline(\$leadId, \$options)
    {
        if (\$leadId instanceof Lead) {
            \$leadId = \$leadId->getId();
        }
        \$qb = \$this->_em->getConnection()->createQueryBuilder();
        \$qb->from(MAUTIC_TABLE_PREFIX.\x27email_stat_replies\x27, \x27reply\x27)
            ->innerJoin(\x27reply\x27, MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27stat\x27, \x27reply.stat_id = stat.id\x27)
            ->leftJoin(\x27stat\x27, MAUTIC_TABLE_PREFIX.\x27emails\x27, \x27email\x27, \x27stat.email_id = email.id\x27)
            ->leftJoin(\x27stat\x27, MAUTIC_TABLE_PREFIX.\x27email_copies\x27, \x27email_copy\x27, \x27stat.copy_id = email_copy.id\x27);

        if (null !== \$leadId) {
            \$qb->andWhere(\x27stat.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$leadId);
        }

        if (!empty(\$options[\x27fromDate\x27])) {
            /** @var \\DateTime \$fromDate */
            \$fromDate = \$options[\x27fromDate\x27];
            \$qb->andWhere(\x27reply.date_replied >= :fromDate\x27)
                ->setParameter(\x27fromDate\x27, \$fromDate->format(\x27Y-m-d H:i:s\x27));
        }
        if (!empty(\$options[\x27toDate\x27])) {
            /** @var \\DateTime \$toDate */
            \$toDate = \$options[\x27toDate\x27];
            \$qb->andWhere(\x27reply.date_replied <= :toDate\x27)
                ->setParameter(\x27toDate\x27, \$toDate->format(\x27Y-m-d H:i:s\x27));
        }

        \$qb->addSelect(\x27reply.id\x27)
            ->addSelect(\x27reply.date_replied\x27)
            ->addSelect(\x27stat.lead_id\x27)
            ->addSelect(\x27email.name AS email_name\x27)
            ->addSelect(\x27email.subject\x27)
            ->addSelect(\x27email_copy.subject AS storedSubject\x27);

        return \$this->getTimelineResults(
            \$qb,
            \$options,
            \x27storedSubject, email.subject\x27,
            \x27reply.id\x27,
            [],
            [\x27date_replied\x27]
        );
    }

    public function getTableAlias(): string
    {
        return \x27reply\x27;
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
        return "@bundles/EmailBundle/Entity/EmailReplyRepository.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/EmailReplyRepository.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/EmailReplyRepository.php");
    }
}
