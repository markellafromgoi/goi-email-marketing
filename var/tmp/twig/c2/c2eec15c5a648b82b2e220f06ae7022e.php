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

/* @bundles/CoreBundle/Event/BuilderEvent.php */
class __TwigTemplate_d8d8bf0d150503b95c5d296d46cb281b extends Template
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

use Mautic\\CoreBundle\\Helper\\BuilderTokenHelper;
use Symfony\\Component\\Process\\Exception\\InvalidArgumentException;
use Symfony\\Contracts\\EventDispatcher\\Event;

class BuilderEvent extends Event
{
    protected \$tokens               = [];

    protected \$abTestWinnerCriteria = [];

    /**
     * @var string|string[]
     */
    protected string|array \$tokenFilterText;

    protected string \$tokenFilterTarget;

    public function __construct(
        protected \$translator,
        protected \$entity = null,
        protected \$requested = \x27all\x27,
        protected string \$tokenFilter = \x27\x27,
    ) {
        \$this->tokenFilterTarget = (str_starts_with(\$tokenFilter, \x27{@\x27)) ? \x27label\x27 : \x27token\x27;
        \$this->tokenFilterText   = str_replace([\x27{@\x27, \x27{\x27, \x27}\x27], \x27\x27, \$tokenFilter);
        \$this->tokenFilter       = (\x27label\x27 == \$this->tokenFilterTarget) ? \$this->tokenFilterText : str_replace(\x27{@\x27, \x27{\x27, \$tokenFilter);
    }

    /**
     * Get list of AB Test winner criteria.
     */
    public function getAbTestWinnerCriteria(): array
    {
        uasort(
            \$this->abTestWinnerCriteria,
            fn (\$a, \$b): int => strnatcasecmp(
                \$a[\x27group\x27],
                \$b[\x27group\x27]
            )
        );
        \$array = [\x27criteria\x27 => \$this->abTestWinnerCriteria];

        \$choices = [];
        foreach (\$this->abTestWinnerCriteria as \$k => \$c) {
            \$choices[\$c[\x27group\x27]][\$c[\x27label\x27]] = \$k;
        }
        \$array[\x27choices\x27] = \$choices;

        return \$array;
    }

    /**
     * Adds an A/B test winner criteria option.
     *
     * @param string \$key - a unique identifier; it is recommended that it be namespaced i.e. lead.points
     * @param array{
     *   group: string,
     *   label: string,
     *   event: string,
     *   formType?: string,
     *   formTypeOptions?: string
     * } \$criteria Can contain the following keys:
     *  - group - (required) translation string to group criteria by in the dropdown select list
     *  - label - (required) what to display in the list
     *  - event - (required) event class constant that will receieve the DetermineWinnerEvent for further handling. E.g. `HelloWorldEvents::ON_DETERMINE_PLANET_VISIT_WINNER`
     *  - formType - (optional) name of the form type SERVICE for the criteria
     *  - formTypeOptions - (optional) array of options to pass to the formType service
     */
    public function addAbTestWinnerCriteria(\$key, array \$criteria): void
    {
        if (array_key_exists(\$key, \$this->abTestWinnerCriteria)) {
            throw new InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another criteria. Please use a different key.\");
        }

        // check for required keys
        \$this->verifyCriteria(
            [\x27group\x27, \x27label\x27, \x27event\x27],
            \$criteria
        );

        // translate the group
        \$criteria[\x27group\x27]                = \$this->translator->trans(\$criteria[\x27group\x27]);
        \$this->abTestWinnerCriteria[\$key] = \$criteria;
    }

    private function verifyCriteria(array \$keys, array \$criteria): void
    {
        foreach (\$keys as \$k) {
            if (!array_key_exists(\$k, \$criteria)) {
                throw new InvalidArgumentException(\"The key, \x27\$k\x27 is missing.\");
            }
        }
    }

    /**
     * @param bool \$convertToLinks
     */
    public function addTokens(array \$tokens, \$convertToLinks = false): void
    {
        if (\$convertToLinks) {
            array_walk(\$tokens, function (&\$val, \$key): void {
                \$val = \x27a:\x27.\$val;
            });
        }

        \$this->tokens = array_merge(\$this->tokens, \$tokens);
    }

    public function addToken(\$key, \$value): void
    {
        \$this->tokens[\$key] = \$value;
    }

    /**
     * Get token array.
     *
     * @return array
     */
    public function getTokens(\$withBC = true)
    {
        if (false === \$withBC) {
            \$tokens = [];
            foreach (\$this->tokens as \$key => \$value) {
                if (!str_starts_with(\$key, \x27{leadfield\x27)) {
                    \$tokens[\$key] = \$value;
                }
            }

            return \$tokens;
        }

        return \$this->tokens;
    }

    /**
     * Check if tokens have been requested.
     * Pass in string or array of tokens to filter against if filterType == token.
     *
     * @param string|array|null \$tokenKeys
     */
    public function tokensRequested(\$tokenKeys = null): bool
    {
        if (\$requested = \$this->getRequested(\x27tokens\x27)) {
            if (!empty(\$this->tokenFilter) && \x27token\x27 == \$this->tokenFilterTarget) {
                if (!is_array(\$tokenKeys)) {
                    \$tokenKeys = [\$tokenKeys];
                }

                \$found = false;
                foreach (\$tokenKeys as \$token) {
                    if (0 === stripos(\$token, \$this->tokenFilter)) {
                        \$found = true;
                        break;
                    }
                }

                if (!\$found) {
                    \$requested = false;
                }
            }
        }

        return \$requested;
    }

    /**
     * Get text of the search filter.
     */
    public function getTokenFilter(): array
    {
        return [
            \x27target\x27 => \$this->tokenFilterTarget,
            \x27filter\x27 => \$this->tokenFilterText,
        ];
    }

    /**
     * Simple token filtering.
     *
     * @param array \$tokens array(\x27token\x27 => \x27label\x27)
     *
     * @return array
     */
    public function filterTokens(\$tokens)
    {
        \$filter = \$this->tokenFilter;

        if (empty(\$filter)) {
            return \$tokens;
        }

        if (\x27label\x27 == \$this->tokenFilterTarget) {
            // Do a search against the label
            \$tokens = array_filter(
                \$tokens,
                fn (\$v): bool => 0 === stripos(\$v, \$filter)
            );
        } else {
            // Do a search against the token
            \$found = array_filter(
                array_keys(\$tokens),
                fn (\$k): bool => 0 === stripos(\$k, \$filter)
            );

            \$tokens = array_intersect_key(\$tokens, array_flip(\$found));
        }

        return \$tokens;
    }

    /**
     * Add tokens from a BuilderTokenHelper.
     *
     * @param string \$labelColumn
     * @param string \$valueColumn
     * @param bool   \$convertToLinks If true, the tokens will be converted to links
     */
    public function addTokensFromHelper(
        BuilderTokenHelper \$tokenHelper,
        \$tokens,
        \$labelColumn = \x27name\x27,
        \$valueColumn = \x27id\x27,
        \$convertToLinks = false,
    ): void {
        \$tokens = \$this->getTokensFromHelper(\$tokenHelper, \$tokens, \$labelColumn, \$valueColumn);
        if (null == \$tokens) {
            \$tokens = [];
        }

        \$this->addTokens(
            \$tokens,
            \$convertToLinks
        );
    }

    /**
     * Get tokens from a BuilderTokenHelper.
     *
     * @return array|void
     */
    public function getTokensFromHelper(BuilderTokenHelper \$tokenHelper, \$tokens, \$labelColumn = \x27name\x27, \$valueColumn = \x27id\x27)
    {
        return \$tokenHelper->getTokens(
            \$tokens,
            \x27label\x27 == \$this->tokenFilterTarget ? \$this->tokenFilterText : \x27\x27,
            \$labelColumn,
            \$valueColumn
        );
    }

    /**
     * Check if AB Test Winner Criteria has been requested.
     */
    public function abTestWinnerCriteriaRequested(): bool
    {
        return \$this->getRequested(\x27abTestWinnerCriteria\x27);
    }

    protected function getRequested(\$type): bool
    {
        if (is_array(\$this->requested)) {
            return in_array(\$type, \$this->requested);
        }

        return \$this->requested == \$type || \x27all\x27 == \$this->requested;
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
        return "@bundles/CoreBundle/Event/BuilderEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/BuilderEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/BuilderEvent.php");
    }
}
