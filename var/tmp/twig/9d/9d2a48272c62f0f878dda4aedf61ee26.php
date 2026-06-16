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

/* @bundles/CoreBundle/Event/CustomButtonEvent.php */
class __TwigTemplate_b4760d5e6d7c32263cd116898387387e extends Template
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

use Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper;
use Symfony\\Component\\HttpFoundation\\Request;

class CustomButtonEvent extends AbstractCustomRequestEvent
{
    /**
     * @var array
     */
    protected \$buttons = [];

    public function __construct(
        protected \$location,
        Request \$request,
        array \$buttons = [],
        protected \$item = null,
    ) {
        parent::__construct(\$request);

        foreach (\$buttons as \$button) {
            \$this->buttons[\$this->generateButtonKey(\$button)] = \$button;
        }
    }

    /**
     * @return mixed
     */
    public function getLocation()
    {
        return \$this->location;
    }

    /**
     * @return array
     */
    public function getButtons()
    {
        return \$this->buttons;
    }

    /**
     * Add an array of buttons.
     *
     * @return \$this
     */
    public function addButtons(array \$buttons, \$location = null, \$route = null)
    {
        if (!\$this->checkLocationContext(\$location) || !\$this->checkRouteContext(\$route)) {
            return \$this;
        }

        foreach (\$buttons as \$button) {
            if (!isset(\$button[\x27priority\x27])) {
                \$button[\x27priority\x27] = 0;
            }

            \$this->buttons[\$this->generateButtonKey(\$button)] = \$button;
        }

        return \$this;
    }

    /**
     * Add a single button.
     *
     * @param string|null \$location
     * @param string|null \$route
     *
     * @return \$this
     */
    public function addButton(array \$button, \$location = null, \$route = null)
    {
        if (!\$this->checkLocationContext(\$location) || !\$this->checkRouteContext(\$route)) {
            return \$this;
        }

        if (!isset(\$button[\x27priority\x27])) {
            \$button[\x27priority\x27] = 0;
        }

        \$this->buttons[\$this->generateButtonKey(\$button)] = \$button;

        return \$this;
    }

    public function removeButton(\$button): void
    {
        \$buttonKey = \$this->generateButtonKey(\$button);
        if (isset(\$this->buttons[\$buttonKey])) {
            unset(\$this->buttons[\$buttonKey]);
        }
    }

    /**
     * @return mixed
     */
    public function getItem()
    {
        return \$this->item;
    }

    public function checkLocationContext(\$location): bool
    {
        if (null !== \$location) {
            if ((is_array(\$location) && !in_array(\$this->location, \$location)) || (is_string(\$location) && \$location !== \$this->location)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Generate a button ID that can be overridden by other plugins.
     */
    protected function generateButtonKey(\$button): string
    {
        \$buttonKey = \x27\x27;
        if (!empty(\$button[\x27btnText\x27])) {
            \$buttonKey .= \$button[\x27btnText\x27];
        } elseif (isset(\$button[\x27confirm\x27])) {
            if (!empty(\$button[\x27confirm\x27][\x27btnText\x27])) {
                \$buttonKey .= \$button[\x27confirm\x27][\x27btnText\x27];
            }

            if (!empty(\$button[\x27confirm\x27][\x27template\x27])) {
                \$buttonKey .= \$button[\x27confirm\x27][\x27template\x27];
            }

            if (!empty(\$button[\x27confirm\x27][\x27iconClass\x27])) {
                \$buttonKey .= \$button[\x27confirm\x27][\x27iconClass\x27];
            }
        }

        if (!empty(\$button[\x27iconClass\x27])) {
            \$buttonKey .= \$button[\x27iconClass\x27];
        }

        // Ensure buttons aren\x27t overwritten unintentionally
        if (empty(\$buttonKey)) {
            \$buttonKey = uniqid(time());
        }

        if (ButtonHelper::LOCATION_NAVBAR !== \$this->location) {
            // Include the request
            [\$currentRoute, \$routeParams] = \$this->getRoute(true);

            \$buttonKey .= \$currentRoute;

            foreach (\$routeParams as \$paramKey => \$paramValue) {
                \$buttonKey .= \$paramKey.\$paramValue;
            }
        }

        return \$buttonKey;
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
        return "@bundles/CoreBundle/Event/CustomButtonEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/CustomButtonEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/CustomButtonEvent.php");
    }
}
