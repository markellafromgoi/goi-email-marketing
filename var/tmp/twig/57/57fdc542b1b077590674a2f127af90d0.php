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

/* @bundles/CoreBundle/Event/CustomTemplateEvent.php */
class __TwigTemplate_8527cf49949ec7be7dd3b567b15e888b extends Template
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

namespace Mautic\\CoreBundle\\Event;

use Symfony\\Component\\HttpFoundation\\Request;

class CustomTemplateEvent extends AbstractCustomRequestEvent
{
    protected string \$template;

    /**
     * @param array<string, string> \$vars
     */
    public function __construct(
        ?Request \$request = null,
        string \$template = \x27\x27,
        protected array \$vars = [],
    ) {
        parent::__construct(\$request);

        if (\x27\x27 === \$template) {
            throw new \\InvalidArgumentException(\x27\$template is required\x27);
        }

        \$this->template = \$template;
    }

    public function getTemplate(): string
    {
        return \$this->template;
    }

    public function setTemplate(string \$template): self
    {
        \$this->template = \$template;

        \$this->stopPropagation();

        return \$this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getVars(): array
    {
        return \$this->vars;
    }

    /**
     * @param array<string, mixed> \$vars
     */
    public function setVars(array \$vars): self
    {
        \$this->vars = \$vars;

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
        return "@bundles/CoreBundle/Event/CustomTemplateEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/CustomTemplateEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/CustomTemplateEvent.php");
    }
}
