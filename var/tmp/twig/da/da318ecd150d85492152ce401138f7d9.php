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

/* @bundles/CoreBundle/Doctrine/Connection/PrimaryReadReplicaConnectionWrapper.php */
class __TwigTemplate_5f293da274f39b00d8dac68620a1628e extends Template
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

namespace Mautic\\CoreBundle\\Doctrine\\Connection;

use Doctrine\\DBAL\\Connections\\PrimaryReadReplicaConnection;
use Doctrine\\DBAL\\Exception;

class PrimaryReadReplicaConnectionWrapper extends PrimaryReadReplicaConnection
{
    /**
     * @param array<string, string> \$dbParams
     *
     * @throws Exception
     */
    public function initConnection(array \$dbParams): void
    {
        \$params = \$this->getParams();

        if (\$this->isConnected()) {
            \$this->close();
        }

        \$params[\x27host\x27]     = \$dbParams[\x27host\x27];
        \$params[\x27port\x27]     = (int) \$dbParams[\x27port\x27];
        \$params[\x27dbname\x27]   = \$dbParams[\x27name\x27];
        \$params[\x27user\x27]     = \$dbParams[\x27user\x27];
        \$params[\x27password\x27] = \$dbParams[\x27password\x27];
        \$this->__construct(\$params, \$this->_driver, \$this->_config, \$this->_eventManager);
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
        return "@bundles/CoreBundle/Doctrine/Connection/PrimaryReadReplicaConnectionWrapper.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/Connection/PrimaryReadReplicaConnectionWrapper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/Connection/PrimaryReadReplicaConnectionWrapper.php");
    }
}
