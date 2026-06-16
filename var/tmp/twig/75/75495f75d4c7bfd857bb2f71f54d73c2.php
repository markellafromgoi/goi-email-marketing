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

/* @bundles/EmailBundle/Entity/CopyRepository.php */
class __TwigTemplate_062f99e758227c39dea8d74b10d2c4d4 extends Template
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

use Doctrine\\ORM\\NoResultException;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Copy>
 */
class CopyRepository extends CommonRepository
{
    /**
     * @param string \$hash
     * @param string \$subject
     * @param string \$body
     * @param string \$bodyText
     */
    public function saveCopy(\$hash, \$subject, \$body, \$bodyText): bool
    {
        \$db = \$this->getEntityManager()->getConnection();

        try {
            \$db->insert(
                MAUTIC_TABLE_PREFIX.\x27email_copies\x27,
                [
                    \x27id\x27           => \$hash,
                    \x27body\x27         => \$body,
                    \x27body_text\x27    => \$bodyText,
                    \x27subject\x27      => \$subject,
                    \x27date_created\x27 => (new \\DateTime())->setTimezone(new \\DateTimeZone(\x27UTC\x27))->format(\x27Y-m-d H:i:s\x27),
                ]
            );

            return true;
        } catch (\\Exception \$e) {
            error_log(\$e);

            return false;
        }
    }

    /**
     * @param string \$string md5 hash or content
     *
     * @return array
     */
    public function findByHash(\$string, \$subject = null)
    {
        if (null !== \$subject) {
            // Combine subject with \$string and hash together
            \$string = \$subject.\$string;
        }

        // Assume that \$string is already a md5 hash if 32 characters
        \$hash = (32 !== strlen(\$string)) ? \$hash = md5(\$string) : \$string;

        \$q = \$this->createQueryBuilder(\$this->getTableAlias());
        \$q->where(
            \$q->expr()->eq(\$this->getTableAlias().\x27.id\x27, \x27:id\x27)
        )
            ->setParameter(\x27id\x27, \$hash);

        try {
            \$result = \$q->getQuery()->getSingleResult();
        } catch (NoResultException) {
            \$result = null;
        }

        return \$result;
    }

    public function getTableAlias(): string
    {
        return \x27ec\x27;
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
        return "@bundles/EmailBundle/Entity/CopyRepository.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/CopyRepository.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/CopyRepository.php");
    }
}
