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

/* @bundles/PointBundle/Entity/GroupContactScoreRepository.php */
class __TwigTemplate_713f756b1a5d177fb4580303bf6d91b4 extends Template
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

namespace Mautic\\PointBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<GroupContactScore>
 */
class GroupContactScoreRepository extends CommonRepository
{
    public function compareScore(int \$leadId, int \$groupId, int \$score, string \$operatorExpr): bool
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27lcs.contact_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.GroupContactScore::TABLE_NAME, \x27lcs\x27);

        \$expr = \$q->expr()->and(
            \$q->expr()->eq(\x27lcs.contact_id\x27, \x27:lead\x27),
            \$q->expr()->eq(\x27lcs.group_id\x27, \x27:groupId\x27),
            \$q->expr()->\$operatorExpr(\x27lcs.score\x27, \x27:score\x27),
        );

        \$q->where(\$expr)
            ->setParameter(\x27lead\x27, \$leadId)
            ->setParameter(\x27groupId\x27, \$groupId)
            ->setParameter(\x27score\x27, \$score);

        return false !== \$q->executeQuery()->fetchOne();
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
        return "@bundles/PointBundle/Entity/GroupContactScoreRepository.php";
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
        return new Source("", "@bundles/PointBundle/Entity/GroupContactScoreRepository.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/GroupContactScoreRepository.php");
    }
}
