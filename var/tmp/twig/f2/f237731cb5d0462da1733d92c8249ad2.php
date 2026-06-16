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

/* @bundles/WebhookBundle/Entity/Log.php */
class __TwigTemplate_195b53650d0bfaebfb783e0064d1f5d2 extends Template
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

namespace Mautic\\WebhookBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class Log
{
    /**
     * @var int
     */
    private \$id;

    /**
     * @var Webhook
     */
    private \$webhook;

    /**
     * @var string
     */
    private \$statusCode;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateAdded;

    /**
     * @var float|null
     */
    private \$runtime;

    private ?string \$note = null;

    public static function loadMetadata(ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27webhook_logs\x27)
            ->setCustomRepositoryClass(LogRepository::class)
            ->addIndex([\x27webhook_id\x27, \x27date_added\x27], \x27webhook_id_date_added\x27)
            ->addId();

        \$builder->createManyToOne(\x27webhook\x27, \x27Webhook\x27)
            ->inversedBy(\x27logs\x27)
            ->addJoinColumn(\x27webhook_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27statusCode\x27, Types::STRING)
            ->columnName(\x27status_code\x27)
            ->length(50)
            ->build();

        \$builder->addNullableField(\x27dateAdded\x27, Types::DATETIME_MUTABLE, \x27date_added\x27);
        \$builder->addNullableField(\x27note\x27, Types::STRING);
        \$builder->addNullableField(\x27runtime\x27, Types::FLOAT);
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return Webhook
     */
    public function getWebhook()
    {
        return \$this->webhook;
    }

    /**
     * @return Log
     */
    public function setWebhook(Webhook \$webhook)
    {
        \$this->webhook = \$webhook;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getStatusCode()
    {
        return \$this->statusCode;
    }

    /**
     * @param mixed \$statusCode
     *
     * @return Log
     */
    public function setStatusCode(\$statusCode)
    {
        \$this->statusCode = \$statusCode;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @return Log
     */
    public function setDateAdded(\\DateTime \$dateAdded)
    {
        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    public function getNote(): ?string
    {
        return \$this->note;
    }

    /**
     * Strips tags and keeps first 191 characters so it would fit in the varchar 191 limit.
     */
    public function setNote(?string \$note): self
    {
        \$this->note = \$note ? substr(strip_tags(iconv(\x27UTF-8\x27, \x27UTF-8//IGNORE\x27, \$note)), 0, 190) : \$note;

        return \$this;
    }

    /**
     * @return float
     */
    public function getRuntime()
    {
        return \$this->runtime;
    }

    /**
     * @param float \$runtime
     *
     * @return Log
     */
    public function setRuntime(\$runtime)
    {
        \$this->runtime = round(\$runtime, 2);

        return \$this;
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
        return "@bundles/WebhookBundle/Entity/Log.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/Log.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/Log.php");
    }
}
