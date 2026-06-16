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

/* @bundles/FormBundle/Entity/FieldRepository.php */
class __TwigTemplate_0ab417273797ab0eb5e1e5a1de5f84d5 extends Template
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

namespace Mautic\\FormBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\LeadBundle\\Entity\\LeadField;

/**
 * @extends CommonRepository<Field>
 */
class FieldRepository extends CommonRepository
{
    public function fieldExistsByFormAndType(int \$formId, string \$type): bool
    {
        return (bool) \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x271\x27)
            ->from(MAUTIC_TABLE_PREFIX.Field::TABLE_NAME, \x27f\x27)
            ->where(\x27f.type = :type\x27)
            ->andWhere(\x27f.form_id = :formId\x27)
            ->setParameter(\x27type\x27, \$type)
            ->setParameter(\x27formId\x27, \$formId)
            ->executeQuery()
            ->fetchOne();
    }

    /**
     * @return Field[]
     */
    public function getFormFieldsMappedToLeadField(LeadField \$customField): array
    {
        \$qb = \$this->createQueryBuilder(\x27f\x27)
            ->select(\x27f\x27)
            ->where(\x27f.mappedField = :customField\x27)
            ->setParameter(\x27customField\x27, \$customField->getAlias());

        return \$qb->getQuery()->getResult();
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
        return "@bundles/FormBundle/Entity/FieldRepository.php";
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
        return new Source("", "@bundles/FormBundle/Entity/FieldRepository.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/FieldRepository.php");
    }
}
