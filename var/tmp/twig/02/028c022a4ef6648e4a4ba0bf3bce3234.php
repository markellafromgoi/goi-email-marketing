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

/* @bundles/CampaignBundle/Entity/FailedLeadEventLog.php */
class __TwigTemplate_fc4bc3fb1e29fc2fcb444f35b994bad8 extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class FailedLeadEventLog
{
    /**
     * @var LeadEventLog
     */
    private \$log;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateAdded;

    /**
     * @var string|null
     */
    private \$reason;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27campaign_lead_event_failed_log\x27)
            ->setCustomRepositoryClass(FailedLeadEventLogRepository::class)
            ->addIndex([\x27date_added\x27], \x27campaign_event_failed_date\x27);

        \$builder->createOneToOne(\x27log\x27, \x27LeadEventLog\x27)
            ->makePrimaryKey()
            ->inversedBy(\x27failedLog\x27)
            ->addJoinColumn(\x27log_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->addDateAdded();

        \$builder->addNullableField(\x27reason\x27, \x27text\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27campaignEventFailedLog\x27)
            ->addProperties(
                [
                    \x27dateAdded\x27,
                    \x27reason\x27,
                ]
            )
            ->build();
    }

    /**
     * @return LeadEventLog
     */
    public function getLog()
    {
        return \$this->log;
    }

    /**
     * @return FailedLeadEventLog
     */
    public function setLog(?LeadEventLog \$log = null)
    {
        \$this->log = \$log;

        if (\$log) {
            \$log->setFailedLog(\$this);
        }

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
     * @return FailedLeadEventLog
     */
    public function setDateAdded(?\\DateTime \$dateAdded = null)
    {
        if (null === \$dateAdded) {
            \$dateAdded = new \\DateTime();
        }

        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * @return string
     */
    public function getReason()
    {
        return \$this->reason;
    }

    /**
     * @param string \$reason
     *
     * @return FailedLeadEventLog
     */
    public function setReason(\$reason)
    {
        \$this->reason = \$reason;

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
        return "@bundles/CampaignBundle/Entity/FailedLeadEventLog.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/FailedLeadEventLog.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/FailedLeadEventLog.php");
    }
}
