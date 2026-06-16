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

/* @bundles/LeadBundle/Entity/LeadNoteRepository.php */
class __TwigTemplate_2061de26dba5a295eb9554819c002a51 extends Template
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

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<LeadNote>
 */
class LeadNoteRepository extends CommonRepository
{
    /**
     * {@inhertidoc}.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\x27n\x27)
            ->select(\x27n\x27);
        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @return mixed
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getNoteCount(\$leadId, \$filter = null, \$noteTypes = null)
    {
        \$q = \$this
            ->createQueryBuilder(\x27n\x27);
        \$q->select(\x27count(n.id) as note_count\x27)
            ->where(\$q->expr()->eq(\x27IDENTITY(n.lead)\x27, \x27:lead\x27))
            ->setParameter(\x27lead\x27, \$leadId);

        if (null != \$filter) {
            \$q->andWhere(
                \$q->expr()->like(\x27n.text\x27, \x27:filter\x27)
            )->setParameter(\x27filter\x27, \x27%\x27.\$filter.\x27%\x27);
        }

        if (null != \$noteTypes) {
            \$q->andWhere(
                \$q->expr()->in(\x27n.type\x27, \x27:noteTypes\x27)
            )->setParameter(\x27noteTypes\x27, \$noteTypes);
        }

        \$results = \$q->getQuery()->getArrayResult();

        return \$results[0][\x27note_count\x27];
    }

    public function getTableAlias(): string
    {
        return \x27n\x27;
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \x27n.text\x27,
            ]
        );
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        \$command                 = \$filter->command;
        \$string                  = \$filter->string;
        \$unique                  = \$this->generateRandomParameterName();
        \$returnParameter         = false; // returning a parameter that is not used will lead to a Doctrine error
        [\$expr, \$parameters]     = parent::addSearchCommandWhereClause(\$q, \$filter);

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.lead.note.searchcommand.type\x27):
            case \$this->translator->trans(\x27mautic.lead.note.searchcommand.type\x27, [], null, \x27en_US\x27):
                switch (\$string) {
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.general\x27):
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.general\x27, [], null, \x27en_US\x27):
                        \$filter->string  = \x27general\x27;
                        \$returnParameter = true;
                        break;
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.call\x27):
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.call\x27, [], null, \x27en_US\x27):
                        \$filter->string  = \x27call\x27;
                        \$returnParameter = true;
                        break;
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.email\x27):
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.email\x27, [], null, \x27en_US\x27):
                        \$filter->string  = \x27email\x27;
                        \$returnParameter = true;
                        break;
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.meeting\x27):
                    case \$this->translator->trans(\x27mautic.lead.note.searchcommand.meeting\x27, [], null, \x27en_US\x27):
                        \$filter->string  = \x27meeting\x27;
                        \$returnParameter = true;
                        break;
                }
                \$expr           = \$q->expr()->eq(\x27n.type\x27, \":\$unique\");
                \$filter->strict = true;
                break;
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * @return array<string, string[]>
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.lead.note.searchcommand.type\x27 => [
                \x27mautic.lead.note.searchcommand.general\x27,
                \x27mautic.lead.note.searchcommand.call\x27,
                \x27mautic.lead.note.searchcommand.email\x27,
                \x27mautic.lead.note.searchcommand.meeting\x27,
            ],
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$this->_em->getConnection()->createQueryBuilder()
            ->update(MAUTIC_TABLE_PREFIX.\x27lead_notes\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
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
        return "@bundles/LeadBundle/Entity/LeadNoteRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadNoteRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadNoteRepository.php");
    }
}
