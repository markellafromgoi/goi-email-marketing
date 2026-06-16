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

/* @bundles/EmailBundle/Entity/EmailReply.php */
class __TwigTemplate_8f997934f25a666e8068aae81b1cbc63 extends Template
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

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Ramsey\\Uuid\\Uuid;

class EmailReply
{
    private string \$id;

    private \\DateTimeInterface \$dateReplied;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27email_stat_replies\x27)
            ->setCustomRepositoryClass(EmailReplyRepository::class)
            ->addIndex([\x27stat_id\x27, \x27message_id\x27], \x27email_replies\x27)
            ->addIndex([\x27date_replied\x27], \x27date_email_replied\x27);

        \$builder->addUuid();

        \$builder->createManyToOne(\x27stat\x27, Stat::class)
            ->inversedBy(\x27replies\x27)
            ->addJoinColumn(\x27stat_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27dateReplied\x27, \x27datetime\x27)
            ->columnName(\x27date_replied\x27)
            ->build();

        \$builder->createField(\x27messageId\x27, \x27string\x27)
            ->columnName(\x27message_id\x27)
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27emailReply\x27)
            ->addProperties(
                [
                    \x27uuid\x27,
                    \x27dateReplied\x27,
                    \x27messageId\x27,
                ]
            )
            ->build();
    }

    /**
     * @param string \$messageId
     */
    public function __construct(
        private Stat \$stat,
        private \$messageId,
        ?\\DateTime \$dateReplied = null,
    ) {
        \$this->id          = Uuid::uuid4()->toString();
        \$this->dateReplied = \$dateReplied ?? new \\DateTime();
    }

    public function getId(): string
    {
        return \$this->id;
    }

    /**
     * @return Stat
     */
    public function getStat()
    {
        return \$this->stat;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateReplied()
    {
        return \$this->dateReplied;
    }

    /**
     * @return string
     */
    public function getMessageId()
    {
        return \$this->messageId;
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
        return "@bundles/EmailBundle/Entity/EmailReply.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/EmailReply.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/EmailReply.php");
    }
}
