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

/* @bundles/LeadBundle/Entity/FrequencyRule.php */
class __TwigTemplate_8e2f11fc8fc73bfb8946b5e7a6dd85bc extends Template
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

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CommonEntity;

class FrequencyRule extends CommonEntity
{
    public const TIME_DAY   = \x27DAY\x27;

    public const TIME_WEEK  = \x27WEEK\x27;

    public const TIME_MONTH = \x27MONTH\x27;

    /**
     * @var int
     */
    private \$id;

    /**
     * @var Lead
     */
    private \$lead;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateAdded;

    /**
     * @var int|null
     */
    private \$frequencyNumber;

    /**
     * @var string|null
     */
    private \$frequencyTime;

    /**
     * @var string
     */
    private \$channel;

    /**
     * @var bool
     */
    private \$preferredChannel = 0;

    /**
     * @var \\DateTimeInterface
     */
    private \$pauseFromDate;

    /**
     * @var \\DateTimeInterface
     */
    private \$pauseToDate;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27lead_frequencyrules\x27)
            ->setCustomRepositoryClass(FrequencyRuleRepository::class)
            ->addIndex([\x27channel\x27], \x27channel_frequency\x27)
            ->addIndex([\x27lead_id\x27, \x27date_added\x27], \x27idx_frequency_date_added\x27);

        \$builder->addId();

        \$builder->addLead(false, \x27CASCADE\x27, false, \x27frequencyRules\x27);

        \$builder->addDateAdded();

        \$builder->addNamedField(\x27frequencyNumber\x27, \x27smallint\x27, \x27frequency_number\x27, true);

        \$builder->createField(\x27frequencyTime\x27, \x27string\x27)
            ->columnName(\x27frequency_time\x27)
            ->nullable()
            ->length(25)
            ->build();

        \$builder->createField(\x27channel\x27, \x27string\x27)
            ->build();

        \$builder->createField(\x27preferredChannel\x27, \x27boolean\x27)
            ->columnName(\x27preferred_channel\x27)
            ->build();

        \$builder->createField(\x27pauseFromDate\x27, \x27datetime\x27)
            ->columnName(\x27pause_from_date\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27pauseToDate\x27, \x27datetime\x27)
            ->columnName(\x27pause_to_date\x27)
            ->nullable()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27frequencyRules\x27)
                 ->addListProperties(
                     [
                         \x27channel\x27,
                         \x27frequencyNumber\x27,
                         \x27frequencyTime\x27,
                         \x27preferredChannel\x27,
                         \x27pauseFromDate\x27,
                         \x27pauseToDate\x27,
                     ]
                 )
                 ->addProperties(
                     [
                         \x27lead\x27,
                         \x27dateAdded\x27,
                     ]
                 )
                 ->build();
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param Lead \$lead
     *
     * @return FrequencyRule
     */
    public function setLead(\$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @param \\DateTimeInterface \$dateAdded
     *
     * @return FrequencyRule
     */
    public function setDateAdded(\$dateAdded)
    {
        \$this->isChanged(\x27dateAdded\x27, \$dateAdded);

        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * @return int
     */
    public function getFrequencyNumber()
    {
        return \$this->frequencyNumber;
    }

    /**
     * @param int|null \$frequencyNumber
     *
     * @return FrequencyRule
     */
    public function setFrequencyNumber(\$frequencyNumber)
    {
        \$this->isChanged(\x27frequencyNumber\x27, \$frequencyNumber);

        \$this->frequencyNumber = \$frequencyNumber;

        return \$this;
    }

    /**
     * @return string
     */
    public function getFrequencyTime()
    {
        return \$this->frequencyTime;
    }

    /**
     * @param string|null \$frequencyTime
     *
     * @return FrequencyRule
     */
    public function setFrequencyTime(\$frequencyTime)
    {
        \$this->isChanged(\x27frequencyTime\x27, \$frequencyTime);

        \$this->frequencyTime = \$frequencyTime;

        return \$this;
    }

    /**
     * @return string
     */
    public function getChannel()
    {
        return \$this->channel;
    }

    /**
     * @param string \$channel
     *
     * @return FrequencyRule
     */
    public function setChannel(\$channel)
    {
        \$this->isChanged(\x27channel\x27, \$channel);

        \$this->channel = \$channel;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isPreferredChannel()
    {
        return \$this->preferredChannel;
    }

    /**
     * @return bool
     */
    public function getPreferredChannel()
    {
        return \$this->preferredChannel;
    }

    /**
     * @param bool \$preferredChannel
     *
     * @return FrequencyRule
     */
    public function setPreferredChannel(\$preferredChannel)
    {
        \$this->isChanged(\x27preferredChannel\x27, \$preferredChannel);

        \$this->preferredChannel = \$preferredChannel;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getPauseFromDate()
    {
        return \$this->pauseFromDate;
    }

    /**
     * @return FrequencyRule
     */
    public function setPauseFromDate(?\\DateTime \$pauseFromDate = null)
    {
        \$this->isChanged(\x27pauseFromDate\x27, \$pauseFromDate);

        \$this->pauseFromDate = \$pauseFromDate;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getPauseToDate()
    {
        return \$this->pauseToDate;
    }

    /**
     * @return FrequencyRule
     */
    public function setPauseToDate(?\\DateTime \$pauseToDate = null)
    {
        \$this->isChanged(\x27pauseToDate\x27, \$pauseToDate);

        \$this->pauseToDate = \$pauseToDate;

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
        return "@bundles/LeadBundle/Entity/FrequencyRule.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/FrequencyRule.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/FrequencyRule.php");
    }
}
