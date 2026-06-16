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

/* @bundles/CoreBundle/Helper/SearchStringHelper.php */
class __TwigTemplate_5f1c7cc1f021fdc2ef20cb7b0c39ffd6 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

class SearchStringHelper
{
    public const COMMAND_NEGATE  = 0;

    public const COMMAND_POSIT   = 1;

    public const COMMAND_NEUTRAL = 2;

    /**
     * @var array
     */
    protected \$needsParsing = [
        \x27 \x27,
        \x27(\x27,
        \x27)\x27,
    ];

    /**
     * @var array
     */
    protected \$needsClosing = [
        \x27quote\x27       => \x27\"\x27,
        \x27parenthesis\x27 => \x27(\x27,
    ];

    /**
     * @var array
     */
    protected \$closingChars = [
        \x27quote\x27       => \x27\"\x27,
        \x27parenthesis\x27 => \x27)\x27,
    ];

    public function __construct(?array \$needsParsing = null, ?array \$needsClosing = null, ?array \$closingChars = null)
    {
        if (null !== \$needsParsing) {
            \$this->needsParsing = \$needsParsing;
        }

        if (null !== \$needsClosing) {
            \$this->needsClosing = \$needsClosing;
        }

        if (null !== \$closingChars) {
            \$this->closingChars = \$closingChars;
        }
    }

    /**
     * @param string \$input
     *
     * @return \\stdClass
     */
    public static function parseSearchString(\$input, ?array \$needsParsing = null, ?array \$needsClosing = null, ?array \$closingChars = null)
    {
        \$input = trim(strip_tags(\$input));

        \$self = new self(\$needsParsing, \$needsClosing, \$closingChars);

        return \$self->parseString(\$input);
    }

    public function parseString(\$input)
    {
        return \$this->splitUpSearchString(\$input);
    }

    public static function mergeCommands(&\$filters, array \$commands): void
    {
        if (!isset(\$filters->commands)) {
            \$filters->commands = \$commands;

            return;
        }

        foreach (\$commands as \$command => \$status) {
            if (isset(\$filters->commands[\$command])) {
                if (\$status !== \$filters->commands[\$command]) {
                    \$filters->commands[\$command] = self::COMMAND_NEUTRAL;
                }
            } else {
                \$filters->commands[\$command] = \$status;
            }
        }
    }

    protected function addFilterCommand(&\$filters, \$mergeFilter)
    {
        \$command = \$mergeFilter->command;
        if (\x27is\x27 === \$command) {
            // Special case
            \$command = \$command.\x27:\x27.\$mergeFilter->string;
        }
        if (!empty(\$command)) {
            if (!isset(\$filters->commands[\$command])) {
                \$filters->commands[\$command] = (\$mergeFilter->not) ? self::COMMAND_NEGATE : self::COMMAND_POSIT;
            } else {
                if ((\$mergeFilter->not && self::COMMAND_POSIT === \$filters->commands[\$command]) || !\$mergeFilter->not && self::COMMAND_NEGATE === \$filters->commands[\$command]) {
                    \$filters->commands[\$command] = self::COMMAND_NEUTRAL;
                }
            }
        }
    }

    /**
     * @param string \$input
     * @param string \$baseName
     * @param string \$overrideCommand
     *
     * @return \\stdClass
     */
    protected function splitUpSearchString(\$input, \$baseName = \x27root\x27, \$overrideCommand = \x27\x27)
    {
        \$keyCount                                 = 0;
        \$command                                  = \$overrideCommand;
        \$filters                                  = new \\stdClass();
        \$filters->commands                        = [];
        \$filters->{\$baseName}                     = [];
        \$filters->{\$baseName}[\$keyCount]          = new \\stdClass();
        \$filters->{\$baseName}[\$keyCount]->type    = \x27and\x27;
        \$filters->{\$baseName}[\$keyCount]->command = \$command;
        \$filters->{\$baseName}[\$keyCount]->string  = \x27\x27;
        \$filters->{\$baseName}[\$keyCount]->not     = 0;
        \$filters->{\$baseName}[\$keyCount]->strict  = 0;
        \$chars                                    = str_split(\$input);
        \$pos                                      = 0;
        \$string                                   = \x27\x27;

        // Iterate through every character to ensure that the search string is properly parsed from left to right while
        // considering quotes, parenthesis, and commands
        while (count(\$chars)) {
            \$char = \$chars[\$pos];

            \$string .= \$char;
            unset(\$chars[\$pos]);
            ++\$pos;

            if (\x27:\x27 == \$char) {
                // the string is a command
                \$command = trim(substr(\$string, 0, -1));
                // does this have a negative?
                if (str_starts_with(\$command, \x27!\x27)) {
                    \$filters->{\$baseName}[\$keyCount]->not = 1;
                    \$command                              = substr(\$command, 1);
                }

                if (empty(\$chars)) {
                    // Command hasn\x27t been defined so don\x27t allow empty or could end up searching entire table
                    unset(\$filters->{\$baseName}[\$keyCount]);
                } else {
                    \$filters->{\$baseName}[\$keyCount]->command = \$command;
                    \$string                                   = \x27\x27;
                }
            } elseif (\x27 \x27 == \$char) {
                // arrived at the end of a single word that is not within a quote or parenthesis so add it as standalone
                if (\x27 \x27 != \$string) {
                    \$string = trim(\$string);
                    \$type   = (\x27OR\x27 === \$string || \x27AND\x27 === \$string) ? \$string : \x27\x27;
                    \$this->setFilter(\$filters, \$baseName, \$keyCount, \$string, \$command, \$overrideCommand, true, \$type, !empty(\$chars));
                }
                continue;
            } elseif (in_array(\$char, \$this->needsClosing)) {
                // arrived at a character that has a closing partner and thus needs to be parsed as a group

                // find the closing match
                \$key = array_search(\$char, \$this->needsClosing);

                \$openingCount = 1;
                \$closingCount = 1;

                // reiterate through the rest of the chars to find its closing match
                foreach (\$chars as \$k => \$c) {
                    \$string .= \$c;
                    unset(\$chars[\$k]);
                    ++\$pos;

                    if (\$c === \$this->closingChars[\$key] && \$openingCount === \$closingCount) {
                        // found the matching character (accounts for nesting)

                        // does group have a negative?
                        if (str_starts_with(\$string, \x27!\x27)) {
                            \$filters->{\$baseName}[\$keyCount]->not = 1;
                            \$string                               = substr(\$string, 1);
                        }

                        // remove wrapping grouping chars
                        if (str_starts_with(\$string, \$char) && substr(\$string, -1) === \$c) {
                            \$string = substr(\$string, 1, -1);
                        }

                        // handle characters that support nesting
                        \$neededParsing = false;
                        if (\x27\"\x27 !== \$c) {
                            // check to see if the nested string needs to be parsed as well
                            foreach (\$this->needsParsing as \$parseMe) {
                                if (str_contains(\$string, \$parseMe)) {
                                    \$parsed                                    = \$this->splitUpSearchString(\$string, \x27parsed\x27, \$command);
                                    \$filters->{\$baseName}[\$keyCount]->children = \$parsed->parsed;
                                    \$neededParsing                             = true;
                                    break;
                                }
                            }
                        }

                        \$this->setFilter(\$filters, \$baseName, \$keyCount, \$string, \$command, \$overrideCommand, !\$neededParsing);

                        break;
                    } elseif (\$c === \$char) {
                        // this is another opening char so keep track of it to properly handle nested strings
                        ++\$openingCount;
                    } elseif (\$c === \$this->closingChars[\$key]) {
                        // this is a closing char within a nest but not the one to close the group
                        ++\$closingCount;
                    }
                }
            } elseif (empty(\$chars)) {
                \$filters->{\$baseName}[\$keyCount]->command = \$command;
                \$this->setFilter(\$filters, \$baseName, \$keyCount, \$string, \$command, \$overrideCommand, true, null, false);
            }// else keep concocting chars
        }

        return \$filters;
    }

    private function setFilter(&\$filters, &\$baseName, &\$keyCount, &\$string, &\$command, \$overrideCommand,
        \$setFilter = true,
        \$type = null,
        \$setUpNext = true): void
    {
        if (!empty(\$type)) {
            \$filters->{\$baseName}[\$keyCount]->type = (\x27OR\x27 === \$type || \x27AND\x27 === \$type) ? strtolower(\$type) : \x27and\x27;
        } elseif (\$setFilter) {
            \$string = trim(\$string);

            // remove operators and empty values
            if (in_array(\$string, [\x27\x27, \x27OR\x27, \x27AND\x27])) {
                unset(\$filters->{\$baseName}[\$keyCount]);

                return;
            }

            // Convert search terms to lowercase, but only after checking for operators
            if (!empty(\$filters->{\$baseName}[\$keyCount]->command)) {
                \$string = strtolower(\$string);
            }

            if (!isset(\$filters->{\$baseName}[\$keyCount]->strict)) {
                \$filters->{\$baseName}[\$keyCount]->strict = 0;
            }
            if (!isset(\$filters->{\$baseName}[\$keyCount]->not)) {
                \$filters->{\$baseName}[\$keyCount]->not = 0;
            }

            \$strictPos = strpos(\$string, \x27+\x27);
            \$notPos    = strpos(\$string, \x27!\x27);
            if (0 === \$strictPos || 1 === \$strictPos || 0 === \$notPos || 1 === \$notPos) {
                if (false !== \$strictPos && false !== \$notPos) {
                    // +! or !+
                    \$filters->{\$baseName}[\$keyCount]->strict = 1;
                    \$filters->{\$baseName}[\$keyCount]->not    = 1;
                    \$string                                  = substr(\$string, 2);
                } elseif (0 === \$strictPos && false === \$notPos) {
                    // +
                    \$filters->{\$baseName}[\$keyCount]->strict = 1;
                    \$filters->{\$baseName}[\$keyCount]->not    = 0;
                    \$string                                  = substr(\$string, 1);
                } elseif (false === \$strictPos && 0 === \$notPos) {
                    // !
                    \$filters->{\$baseName}[\$keyCount]->strict = 0;
                    \$filters->{\$baseName}[\$keyCount]->not    = 1;
                    \$string                                  = substr(\$string, 1);
                }
            }

            \$filters->{\$baseName}[\$keyCount]->string = \$string;

            \$this->addFilterCommand(\$filters, \$filters->{\$baseName}[\$keyCount]);

            // setup the next filter
            if (\$setUpNext) {
                ++\$keyCount;
                \$filters->{\$baseName}[\$keyCount]          = new \\stdClass();
                \$filters->{\$baseName}[\$keyCount]->type    = \x27and\x27;
                \$filters->{\$baseName}[\$keyCount]->command = \$overrideCommand;
                \$filters->{\$baseName}[\$keyCount]->string  = \x27\x27;
                \$filters->{\$baseName}[\$keyCount]->not     = 0;
                \$filters->{\$baseName}[\$keyCount]->strict  = 0;
            }
        }
        \$string  = \x27\x27;
        \$command = \$overrideCommand;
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
        return "@bundles/CoreBundle/Helper/SearchStringHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/SearchStringHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/SearchStringHelper.php");
    }
}
