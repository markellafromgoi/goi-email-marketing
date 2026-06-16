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

/* @bundles/EmailBundle/Event/MonitoredEmailEvent.php */
class __TwigTemplate_ecf77c8078c6eca993bef613ad0d140b extends Template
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

namespace Mautic\\EmailBundle\\Event;

use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

class MonitoredEmailEvent extends Event
{
    private array \$folders = [];

    public function __construct(
        private FormBuilderInterface \$formBuilder,
        private array \$data,
    ) {
    }

    /**
     * Get the FormBuilder for monitored_mailboxes FormType.
     *
     * @return FormBuilderInterface
     */
    public function getFormBuilder()
    {
        return \$this->formBuilder;
    }

    /**
     * Insert a folder to configure.
     *
     * @param string \$default
     */
    public function addFolder(\$bundleKey, \$folderKey, \$label, \$default = \x27\x27): void
    {
        \$keyName = (\$folderKey) ? \$bundleKey.\x27_\x27.\$folderKey : \$bundleKey;

        \$this->folders[\$keyName] = [
            \x27label\x27   => \$label,
            \x27default\x27 => \$default,
        ];
    }

    /**
     * Get the value set for a specific bundle/folder.
     *
     * @return string
     */
    public function getData(\$bundleKey, \$folderKey, \$default = \x27\x27)
    {
        \$keyName = \$bundleKey.\x27_\x27.\$folderKey;

        return \$this->data[\$keyName] ?? \$default;
    }

    /**
     * Get array of folders.
     *
     * @return array
     */
    public function getFolders()
    {
        return \$this->folders;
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
        return "@bundles/EmailBundle/Event/MonitoredEmailEvent.php";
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
        return new Source("", "@bundles/EmailBundle/Event/MonitoredEmailEvent.php", "/var/www/html/mautic/app/bundles/EmailBundle/Event/MonitoredEmailEvent.php");
    }
}
