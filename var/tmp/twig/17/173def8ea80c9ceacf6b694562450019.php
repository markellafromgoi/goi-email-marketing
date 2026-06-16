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

/* @bundles/ChannelBundle/Event/ChannelEvent.php */
class __TwigTemplate_0ef13080558af196d95d03ca5d923d19 extends Template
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

namespace Mautic\\ChannelBundle\\Event;

use Mautic\\ChannelBundle\\Model\\MessageModel;
use Mautic\\CoreBundle\\Event\\CommonEvent;

class ChannelEvent extends CommonEvent
{
    /**
     * @var array
     */
    protected \$channels = [];

    /**
     * @var array
     */
    protected \$featureChannels = [];

    /**
     * Adds a submit action to the list of available actions.
     *
     * @param string \$channel a unique identifier; it is recommended that it be namespaced if there are multiple entities in a channel  i.e. something.something
     * @param array  \$config  Should be keyed by the feature it supports that contains an array of feature configuration options. i.e.
     *                        \$config = [
     *                        MessageModel::CHANNEL_FEATURE => [
     *                        \x27lookupFormType\x27       => (optional) Form type class/alias for the channel lookup list,
     *                        \x27propertiesFormType\x27   => (optional) Form type class/alias for the channel properties if a lookup list is not used,
     *
     *                        \x27channelTemplate\x27      => (optional) template to inject UI/DOM into the bottom of the channel\x27s tab
     *                        \x27formTheme\x27           => (optional) theme directory for custom form types
     *
     *                          ]
     *                       ]
     *
     * @return \$this
     */
    public function addChannel(\$channel, array \$config = [])
    {
        \$this->channels[\$channel] = \$config;

        foreach (\$config as \$feature => \$featureConfig) {
            \$this->featureChannels[\$feature][\$channel] = \$featureConfig;
        }

        return \$this;
    }

    /**
     * Returns registered channels with their configs.
     *
     * @return array
     */
    public function getChannelConfigs()
    {
        return \$this->channels;
    }

    /**
     * Returns repository name for the provided channel. Defaults to classic naming convention.
     *
     * @param string \$channel
     *
     * @return string
     */
    public function getRepositoryName(\$channel)
    {
        if (isset(\$this->channels[\$channel][MessageModel::CHANNEL_FEATURE][\x27repository\x27])) {
            return \$this->channels[\$channel][MessageModel::CHANNEL_FEATURE][\x27repository\x27];
        }

        // if not defined, try the classic naming convention
        \$channel = ucfirst(\$channel);
        \$class   = \"\\Mautic\\\\{\$channel}Bundle\\Entity\\\\{\$channel}\";
        \\assert(class_exists(\$class));

        return \$class;
    }

    /**
     * Returns the name of the column holding the channel name for the provided channel. Defaults to \x27name\x27.
     *
     * @param string \$channel
     *
     * @return string
     */
    public function getNameColumn(\$channel)
    {
        return \$this->channels[\$channel][MessageModel::CHANNEL_FEATURE][\x27nameColumn\x27] ?? \x27name\x27;
    }

    /**
     * @return array
     */
    public function getFeatureChannels()
    {
        return \$this->featureChannels;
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
        return "@bundles/ChannelBundle/Event/ChannelEvent.php";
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
        return new Source("", "@bundles/ChannelBundle/Event/ChannelEvent.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Event/ChannelEvent.php");
    }
}
