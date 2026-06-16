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

/* @bundles/LeadBundle/Entity/ContactExportScheduler.php */
class __TwigTemplate_3030ab2030fbf4fbf888b827340a636c extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata as ValidatorClassMetadata;

class ContactExportScheduler
{
    private ?int \$id = null;

    private ?User \$user = null; // Created by

    private \\DateTimeImmutable \$scheduledDateTime;

    /**
     * @var array<mixed>
     */
    private array \$data = [];

    /**
     * @var array<mixed>
     */
    private array \$changes = [];

    /**
     * @template T of ClassMetadata
     *
     * @param T \$metadata
     */
    public static function loadMetadata(ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27contact_export_scheduler\x27);
        \$builder->setCustomRepositoryClass(ContactExportSchedulerRepository::class);
        \$builder->addId();
        \$builder->createManyToOne(\x27user\x27, User::class)
            ->addJoinColumn(\x27user_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();
        \$builder->createField(\x27scheduledDateTime\x27, Types::DATETIME_IMMUTABLE)
            ->columnName(\x27scheduled_datetime\x27)
            ->build();
        \$builder->addNullableField(\x27data\x27, Types::ARRAY);
    }

    public static function loadValidatorMetadata(ValidatorClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27scheduledDate\x27,
            new Assert\\NotBlank(
                [\x27message\x27 => \x27mautic.lead.import.dir.notblank\x27]
            )
        );
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    public function getUser(): ?User
    {
        return \$this->user;
    }

    public function setUser(User \$user): self
    {
        \$this->user = \$user;
        \$this->addChange(\x27user\x27, \$user->getId());

        return \$this;
    }

    public function getScheduledDateTime(): ?\\DateTimeImmutable
    {
        return \$this->scheduledDateTime;
    }

    public function setScheduledDateTime(\\DateTimeImmutable \$scheduledDateTime): self
    {
        \$this->scheduledDateTime = \$scheduledDateTime;
        \$this->addChange(\x27scheduledDateTime\x27, \$scheduledDateTime);

        return \$this;
    }

    /**
     * @return array<mixed>
     */
    public function getData(): array
    {
        return \$this->data;
    }

    /**
     * @param array<mixed> \$data
     */
    public function setData(array \$data): self
    {
        \$this->data = \$data;
        \$this->addChange(\x27data\x27, \$data);

        return \$this;
    }

    /**
     * @return array<mixed>
     */
    public function getChanges(): array
    {
        return \$this->changes;
    }

    /**
     * @param mixed \$value
     */
    private function addChange(string \$property, \$value): void
    {
        \$this->changes[\$property] = \$value;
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
        return "@bundles/LeadBundle/Entity/ContactExportScheduler.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/ContactExportScheduler.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/ContactExportScheduler.php");
    }
}
