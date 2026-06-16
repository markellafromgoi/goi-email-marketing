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

/* @bundles/CoreBundle/Configurator/Configurator.php */
class __TwigTemplate_c634c3cc6cc09e634d2e461d23f9ec5a extends Template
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

namespace Mautic\\CoreBundle\\Configurator;

use Mautic\\CoreBundle\\Configurator\\Step\\StepInterface;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Symfony\\Component\\Process\\Exception\\RuntimeException;

/**
 * @note   This class is based on Sensio\\Bundle\\DistributionBundle\\Configurator\\Configurator
 */
class Configurator
{
    /**
     * Configuration filename.
     */
    protected string \$filename;

    /**
     * Array containing the steps.
     *
     * @var array<int, StepInterface[]>
     */
    protected \$steps = [];

    /**
     * Array containing the sorted steps.
     *
     * @var StepInterface[]
     */
    protected \$sortedSteps = [];

    /**
     * Configuration parameters.
     *
     * @var array<string, mixed>
     */
    protected array \$parameters;

    public function __construct(PathsHelper \$pathsHelper)
    {
        \$this->filename   = ParameterLoader::getLocalConfigFile(\$pathsHelper->getSystemPath(\x27root\x27).\x27/app\x27);
        \$this->parameters = \$this->read();
    }

    /**
     * Check if the configuration path is writable.
     */
    public function isFileWritable(): bool
    {
        // If there\x27s already a file, check it
        if (file_exists(\$this->filename)) {
            return is_writable(\$this->filename);
        }

        // If there isn\x27t already, we check the parent folder
        return is_writable(dirname(\$this->filename));
    }

    /**
     * Add a step to the configurator.
     *
     * @param int \$priority
     */
    public function addStep(StepInterface \$step, \$priority = 0): void
    {
        if (!isset(\$this->steps[\$priority])) {
            \$this->steps[\$priority] = [];
        }

        \$this->steps[\$priority][] = \$step;
        \$this->sortedSteps        = [];
    }

    /**
     * Retrieves the specified step.
     *
     * @param int \$index
     *
     * @return StepInterface[]
     *
     * @throws \\InvalidArgumentException
     */
    public function getStep(\$index)
    {
        if (isset(\$this->steps[\$index])) {
            return \$this->steps[\$index];
        }

        throw new \\InvalidArgumentException(sprintf(\x27There is not a step %s\x27, \$index));
    }

    /**
     * Retrieves the loaded steps in sorted order.
     *
     * @return StepInterface[]
     */
    public function getSteps()
    {
        if ([] === \$this->sortedSteps) {
            \$this->sortedSteps = \$this->getSortedSteps();
        }

        return \$this->sortedSteps;
    }

    /**
     * Sort routers by priority.
     * The highest priority number is the highest priority (reverse sorting).
     *
     * @return StepInterface[]
     */
    private function getSortedSteps(): array
    {
        \$sortedSteps = [];
        krsort(\$this->steps);

        foreach (\$this->steps as \$steps) {
            \$sortedSteps = array_merge(\$sortedSteps, \$steps);
        }

        return \$sortedSteps;
    }

    /**
     * Retrieves the configuration parameters.
     *
     * @return array<string, mixed>
     */
    public function getParameters(): array
    {
        return \$this->parameters;
    }

    /**
     * Return the number of steps in the configurator.
     */
    public function getStepCount(): int
    {
        return count(\$this->getSteps());
    }

    /**
     * Merges parameters to the main configuration.
     *
     * @param array<string, mixed> \$parameters
     */
    public function mergeParameters(array \$parameters): void
    {
        \$this->parameters = array_merge(\$this->parameters, \$parameters);
    }

    /**
     * Fetches the requirements from the defined steps.
     *
     * @return array<string>
     */
    public function getRequirements(): array
    {
        \$majors = [];

        foreach (\$this->getSteps() as \$step) {
            foreach (\$step->checkRequirements() as \$major) {
                \$majors[] = \$major;
            }
        }

        return \$majors;
    }

    /**
     * Fetches the optional settings from the defined steps.
     *
     * @return array<string>
     */
    public function getOptionalSettings(): array
    {
        \$minors = [];

        foreach (\$this->getSteps() as \$step) {
            foreach (\$step->checkOptionalSettings() as \$minor) {
                \$minors[] = \$minor;
            }
        }

        return \$minors;
    }

    /**
     * Renders parameters as a string.
     */
    public function render(): string
    {
        \$string = \"<?php\\n\";
        \$string .= \"\\\$parameters = array(\\n\";

        foreach (\$this->parameters as \$key => \$value) {
            if (\x27\x27 !== \$value) {
                if (is_string(\$value)) {
                    \$value = \"\x27\".addcslashes(\$value, \x27\\\\\\\x27\x27).\"\x27\";
                } elseif (is_bool(\$value)) {
                    \$value = (\$value) ? \x27true\x27 : \x27false\x27;
                } elseif (is_null(\$value)) {
                    \$value = \x27null\x27;
                } elseif (is_array(\$value)) {
                    \$value = \$this->renderArray(\$value);
                }

                \$string .= \"\\t\x27\$key\x27 => \$value,\\n\";
            }
        }

        return \$string.\");\\n\";
    }

    /**
     * @param array<mixed> \$array
     * @param int          \$level
     */
    protected function renderArray(\$array, \$level = 1): string
    {
        \$string = \"array(\\n\";

        \$count = \$counter = count(\$array);
        foreach (\$array as \$key => \$value) {
            if (\$counter === \$count) {
                \$string .= str_repeat(\"\\t\", \$level + 1);
            }
            \$string .= \x27\\\x27\x27.\$key.\x27\\\x27 => \x27;

            if (is_array(\$value)) {
                \$string .= \$this->renderArray(\$value, \$level + 1);
            } else {
                \$string .= \x27\\\x27\x27.addcslashes((string) \$value, \x27\\\\\\\x27\x27).\x27\\\x27\x27;
            }

            --\$counter;
            if (\$counter > 0) {
                \$string .= \",\\n\".str_repeat(\"\\t\", \$level + 1);
            }
        }

        return \$string.(\"\\n\".str_repeat(\"\\t\", \$level).\x27)\x27);
    }

    /**
     * Writes parameters to file.
     *
     * @throws RuntimeException
     */
    public function write(): int
    {
        if (!\$this->isFileWritable()) {
            throw new RuntimeException(\x27Cannot write the config file, the destination is unwritable.\x27);
        }

        \$return = file_put_contents(\$this->filename, \$this->render());

        if (false === \$return) {
            throw new RuntimeException(\x27An error occurred while attempting to write the config file to the filesystem.\x27);
        }

        return \$return;
    }

    /**
     * Reads parameters from file.
     *
     * @return array<string, mixed>
     */
    protected function read(): array
    {
        if (!file_exists(\$this->filename)) {
            return [];
        }

        \$parameters = [];
        include \$this->filename;

        // Return the \$parameters array defined in the file
        return \$parameters;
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
        return "@bundles/CoreBundle/Configurator/Configurator.php";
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
        return new Source("", "@bundles/CoreBundle/Configurator/Configurator.php", "/var/www/html/mautic/app/bundles/CoreBundle/Configurator/Configurator.php");
    }
}
