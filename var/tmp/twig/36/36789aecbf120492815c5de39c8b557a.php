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

/* @bundles/LeadBundle/Entity/UtmTagRepository.php */
class __TwigTemplate_38d8bab52b5975ab741bcf682cc4606a extends Template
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

/**
 * @extends CommonRepository<UtmTag>
 */
class UtmTagRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Get tag entities by lead.
     *
     * @return array
     */
    public function getUtmTagsByLead(?Lead \$lead = null, \$options = [])
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_utmtags\x27, \x27ut\x27);

        if (\$lead instanceof Lead) {
            \$qb->where(\x27ut.lead_id = \x27.(int) \$lead->getId());
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$qb->andWhere(\$qb->expr()->or(
                \$qb->expr()->like(\x27ut.utm_campaign\x27, \$qb->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27)),
                \$qb->expr()->like(\x27ut.utm_content\x27, \$qb->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27)),
                \$qb->expr()->like(\x27ut.utm_medium\x27, \$qb->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27)),
                \$qb->expr()->like(\x27ut.utm_source\x27, \$qb->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27)),
                \$qb->expr()->like(\x27ut.utm_term\x27, \$qb->expr()->literal(\x27%\x27.\$options[\x27search\x27].\x27%\x27))
            ));
        }

        return \$this->getTimelineResults(\$qb, \$options, \x27ut.utm_campaign\x27, \x27ut.date_added\x27, [\x27query\x27], [\x27date_added\x27], null, \x27ut.id\x27);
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
        return "@bundles/LeadBundle/Entity/UtmTagRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/UtmTagRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/UtmTagRepository.php");
    }
}
