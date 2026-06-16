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

/* @bundles/CampaignBundle/EventCollector/Accessor/Event/AbstractEventAccessor.php */
class __TwigTemplate_8af074d1879708d912b6af20f1eeb458 extends Template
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

namespace Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event;

abstract class AbstractEventAccessor
{
    /**
     * @var array
     */
    protected \$systemProperties = [
        \x27label\x27,
        \x27description\x27,
        \x27formType\x27,
        \x27formTypeOptions\x27,
        \x27formTheme\x27,
        \x27timelineTemplate\x27,
        \x27connectionRestrictions\x27,
        \x27channel\x27,
        \x27channelIdField\x27,
    ];

    private array \$extraProperties = [];

    public function __construct(
        protected array \$config,
    ) {
        \$this->filterExtraProperties();
    }

    /**
     * @return string
     */
    public function getLabel()
    {
        return \$this->getProperty(\x27label\x27);
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return \$this->getProperty(\x27description\x27);
    }

    /**
     * @return string
     */
    public function getFormType()
    {
        return \$this->getProperty(\x27formType\x27);
    }

    /**
     * @return array
     */
    public function getFormTypeOptions()
    {
        return \$this->getProperty(\x27formTypeOptions\x27, []);
    }

    /**
     * @return string
     */
    public function getFormTheme()
    {
        return \$this->getProperty(\x27formTheme\x27);
    }

    /**
     * @return string
     */
    public function getTimelineTemplate()
    {
        return \$this->getProperty(\x27timelineTemplate\x27);
    }

    /**
     * @return array
     */
    public function getConnectionRestrictions()
    {
        return \$this->getProperty(\x27connectionRestrictions\x27, []);
    }

    /**
     * @return array
     */
    public function getExtraProperties()
    {
        return \$this->extraProperties;
    }

    /**
     * @return string
     */
    public function getChannel()
    {
        return \$this->getProperty(\x27channel\x27);
    }

    /**
     * @return mixed
     */
    public function getChannelIdField()
    {
        return \$this->getProperty(\x27channelIdField\x27);
    }

    /**
     * @deprecated pre 2.13.0 support; to be removed in 3.0
     */
    public function getConfig()
    {
        return \$this->config;
    }

    /**
     * @param string \$property
     * @param mixed  \$default
     *
     * @return mixed
     */
    protected function getProperty(\$property, \$default = null)
    {
        return \$this->config[\$property] ?? \$default;
    }

    /**
     * Calculate the difference in systemProperties and what was fed to the class.
     */
    private function filterExtraProperties(): void
    {
        \$this->extraProperties = array_diff_key(\$this->config, array_flip(\$this->systemProperties));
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
        return "@bundles/CampaignBundle/EventCollector/Accessor/Event/AbstractEventAccessor.php";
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
        return new Source("", "@bundles/CampaignBundle/EventCollector/Accessor/Event/AbstractEventAccessor.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventCollector/Accessor/Event/AbstractEventAccessor.php");
    }
}
