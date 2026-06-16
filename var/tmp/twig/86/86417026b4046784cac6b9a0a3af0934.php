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

/* @bundles/CoreBundle/Twig/Helper/ButtonHelper.php */
class __TwigTemplate_1cce9d3347aaf77e1b44fed131b64ff9 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomButtonEvent;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Environment;

final class ButtonHelper
{
    /**
     * List dropdown actions.
     */
    public const LOCATION_LIST_ACTIONS = \x27list_actions\x27;

    /**
     * Toolbar actions.
     */
    public const LOCATION_TOOLBAR_ACTIONS = \x27toolbar_actions\x27;

    /**
     * Toolbar actions.
     */
    public const LOCATION_TOOLBAR_BULK_ACTIONS = \x27toolbar_bulk_actions\x27;

    /**
     * Page actions.
     */
    public const LOCATION_PAGE_ACTIONS = \x27page_actions\x27;

    /**
     * Navbar actions.
     */
    public const LOCATION_NAVBAR = \x27navbar_actions\x27;

    /**
     * Bulk actions.
     */
    public const LOCATION_BULK_ACTIONS = \x27bulk_actions\x27;

    /**
     * Buttons are displayed in group and/or dropdown depending on button count.
     */
    public const TYPE_BUTTON_DROPDOWN = \x27button-dropdown\x27;

    /**
     * Buttons are displayed in dropdown depending on button count.
     */
    public const TYPE_DROPDOWN = \x27dropdown\x27;

    /**
     * Buttons are grouped together.
     */
    public const TYPE_GROUP = \x27group\x27;

    /**
     * Location of the buttons.
     *
     * @var string
     */
    private \$location;

    /**
     * @var string|null
     */
    private \$wrapOpeningTag;

    /**
     * @var string|null
     */
    private \$wrapClosingTag;

    private string \$groupType = self::TYPE_GROUP;

    /**
     * @var string|null
     */
    private \$menuLink;

    /**
     * @var array<array<string,mixed>>
     */
    private \$buttons = [];

    private int \$buttonCount = 0;

    private bool \$buttonsFetched = false;

    private ?Request \$request = null;

    /**
     * @var mixed
     */
    private \$item;

    private int \$listMarker = 3;

    public function __construct(
        private Environment \$twig,
        private TranslatorInterface \$translator,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * @param array<array<string,mixed>> \$buttons
     *
     * @return \$this
     */
    public function addButtons(array \$buttons)
    {
        \$this->buttonCount += count(\$buttons);
        \$this->buttons = array_merge(\$this->buttons, \$buttons);

        return \$this;
    }

    /**
     * @param array<string,mixed> \$button
     *
     * @return \$this
     */
    public function addButton(array \$button)
    {
        \$this->buttons[] = \$button;
        ++\$this->buttonCount;

        return \$this;
    }

    /**
     * @param string|null \$wrapOpeningTag
     * @param string|null \$wrapClosingTag
     *
     * @return \$this
     */
    public function setWrappingTags(\$wrapOpeningTag, \$wrapClosingTag)
    {
        \$this->wrapOpeningTag = \$wrapOpeningTag;
        \$this->wrapClosingTag = \$wrapClosingTag;

        return \$this;
    }

    /**
     * @param string \$groupType
     *
     * @return \$this
     */
    public function setGroupType(\$groupType)
    {
        \$this->groupType = \$groupType;

        return \$this;
    }

    /**
     * @param string|null \$menuLink
     *
     * @return \$this
     */
    public function setMenuLink(\$menuLink)
    {
        \$this->menuLink = \$menuLink;

        return \$this;
    }

    /**
     * @return int
     */
    public function getButtonCount()
    {
        return \$this->buttonCount;
    }

    /**
     * @param string \$dropdownHtml
     * @param string \$closingDropdownHtml
     */
    public function renderButtons(\$dropdownHtml = \x27\x27, \$closingDropdownHtml = \x27\x27): string
    {
        \$this->fetchCustomButtons();
        \$this->orderButtons();

        \$content              = \x27\x27;
        \$dropdownHtmlAppended = false;
        if (!empty(\$this->buttons)) {
            \$buttonCount = 0;

            foreach (\$this->buttons as \$button) {
                ++\$buttonCount;

                \$content .= \$this->buildButton(\$button, \$buttonCount);

                \$nextButton = \$buttonCount + 1;
                if (self::TYPE_BUTTON_DROPDOWN == \$this->groupType && \$nextButton === \$this->listMarker && \$buttonCount !== \$this->buttonCount) {
                    \$content .= \$dropdownHtml;
                    \$dropdownHtmlAppended = true;
                }
            }
        }

        if (\$dropdownHtmlAppended) {
            \$content .= \$closingDropdownHtml;
        }

        return \$content;
    }

    /**
     * @return mixed
     */
    public function getLocation()
    {
        return \$this->location;
    }

    /**
     * @param mixed \$location
     *
     * @return ButtonHelper
     */
    public function setLocation(\$location)
    {
        \$this->location = \$location;

        return \$this;
    }

    /**
     * Reset the buttons.
     *
     * @param string \$buttonCount
     * @param string \$groupType
     *
     * @return \$this
     */
    public function reset(Request \$request, \$buttonCount, \$groupType = self::TYPE_GROUP, \$item = null)
    {
        // @escopecz: I think there is a possible bug here
        \$this->location       = \$buttonCount;
        \$this->groupType      = \$groupType;
        \$this->buttonCount    = 0;
        \$this->buttons        = [];
        \$this->buttonsFetched = false;
        \$this->request        = \$request;
        \$this->item           = \$item;
        \$this->listMarker     = 3;
        \$this->wrapOpeningTag = null;
        \$this->wrapClosingTag = null;

        return \$this;
    }

    public function getName(): string
    {
        return \x27buttons\x27;
    }

    /**
     * @param array<string,mixed> \$button
     * @param int                 \$buttonCount
     */
    private function buildButton(\$button, \$buttonCount = 0): string
    {
        \$buttons = \x27\x27;

        // Wrap links in a <li> tag for dropdowns
        if (self::TYPE_DROPDOWN == \$this->groupType || (self::TYPE_BUTTON_DROPDOWN == \$this->groupType && \$buttonCount >= \$this->listMarker)) {
            \$this->wrapOpeningTag = \"<li>\\n\";
            \$this->wrapClosingTag = \"</li>\\n\";
        }

        if (!isset(\$button[\x27attr\x27])) {
            \$button[\x27attr\x27] = [];
        }

        // Add or remove button classes based on group type
        if (self::TYPE_GROUP == \$this->groupType || (self::TYPE_BUTTON_DROPDOWN == \$this->groupType && \$buttonCount < \$this->listMarker)) {
            \$this->addButtonClasses(\$button);
        } elseif (in_array(\$this->groupType, [self::TYPE_BUTTON_DROPDOWN, self::TYPE_DROPDOWN])) {
            \$this->removeButtonClasses(\$button);
        }

        // Render confirm dialog if required
        if (isset(\$button[\x27confirm\x27])) {
            \$button[\x27confirm\x27][\x27btnTextAttr\x27] = \$this->generateTextAttributes(\$button);
            \$buttons .= \$this->wrapOpeningTag.\$this->twig->render(\x27@MauticCore/Helper/confirm.html.twig\x27, \$button[\x27confirm\x27]).
                \"{\$this->wrapClosingTag}\\n\";
        } else {
            // Default `data-toggle` for buttons
            if (!isset(\$button[\x27attr\x27][\x27data-toggle\x27])) {
                \$button[\x27attr\x27][\x27data-toggle\x27] = \x27ajax\x27;
            }

            // Generate tooltip and other attributes
            \$btnTextAttr = \$this->generateTextAttributes(\$button);
            \$tooltip     = \$this->generateTooltipAttributes(\$button);

            // Prepare attributes for the `<a>` tag
            \$attr = \$this->menuLink;
            foreach (\$button[\x27attr\x27] as \$k => \$v) {
                \$attr .= \" \$k=\".\x27\"\x27.\$v.\x27\"\x27;
            }

            // Add aria-label if btnText is set
            if (!empty(\$button[\x27btnText\x27])) {
                \$attr .= \x27 aria-label=\"\x27.\$this->translator->trans(\$button[\x27btnText\x27]).\x27\"\x27;
            }

            // Create button content without extra wrapping span
            \$buttonContent = \x27\x27;

            // Add icon with aria-hidden and focusable attributes
            if (isset(\$button[\x27iconClass\x27])) {
                \$iconTooltip = empty(\$button[\x27btnText\x27]) ? \$tooltip : \x27\x27; // Attach tooltip to icon only if btnText is absent
                \$buttonContent .= \x27<i class=\"\x27.\$button[\x27iconClass\x27].\x27\" aria-hidden=\"true\" focusable=\"false\"\x27.\$iconTooltip.\x27></i> \x27;
            }

            // Add btnText if available, with tooltip if no icon exists or if btnText should carry it
            if (!empty(\$button[\x27btnText\x27])) {
                \$buttonContent .= \x27<span\x27.\$btnTextAttr.\$tooltip.\x27>\x27.\$this->translator->trans(\$button[\x27btnText\x27]).\x27</span>\x27;
            }

            // Build final button structure
            \$buttons .= \"{\$this->wrapOpeningTag}<a{\$attr}>{\$buttonContent}</a>{\$this->wrapClosingTag}\\n\";
        }

        return \$buttons;
    }

    /**
     * @return \$this
     */
    private function fetchCustomButtons()
    {
        if (!\$this->buttonsFetched && \$this->dispatcher->hasListeners(CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS)) {
            \$event = \$this->dispatcher->dispatch(
                new CustomButtonEvent(\$this->location, \$this->request, \$this->buttons, \$this->item),
                CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS
            );
            \$this->buttonsFetched = true;
            \$this->buttons        = \$event->getButtons();
            \$this->buttonCount    = count(\$this->buttons);
        }

        return \$this;
    }

    /**
     * Order buttons by priority.
     */
    private function orderButtons(): void
    {
        foreach (\$this->buttons as \$key => \$button) {
            \$this->validatePriority(\$this->buttons[\$key]);
        }

        uasort(
            \$this->buttons,
            function (\$a, \$b): int {
                \$ap = (isset(\$a[\x27priority\x27]) ? (int) \$a[\x27priority\x27] : 0);
                \$bp = (isset(\$b[\x27priority\x27]) ? (int) \$b[\x27priority\x27] : 0);

                if (\$ap == \$bp) {
                    \$aText = \$bText = \x27\x27;

                    // Sort alphabetically
                    if (isset(\$a[\x27confirm\x27]) && isset(\$a[\x27confirm\x27][\x27btnText\x27])) {
                        \$aText = \$a[\x27confirm\x27][\x27btnText\x27];
                    } elseif (isset(\$a[\x27btnText\x27])) {
                        \$aText = \$a[\x27btnText\x27];
                    }

                    if (isset(\$b[\x27confirm\x27]) && isset(\$b[\x27confirm\x27][\x27btnText\x27])) {
                        \$bText = \$b[\x27confirm\x27][\x27btnText\x27];
                    } elseif (isset(\$b[\x27btnText\x27])) {
                        \$bText = \$b[\x27btnText\x27];
                    }

                    return strcasecmp(\$aText, \$bText);
                }

                return (\$ap > \$bp) ? -1 : 1;
            }
        );

        if (self::TYPE_BUTTON_DROPDOWN == \$this->groupType) {
            // Find the start of the non-primary buttons
            \$counter = 0;
            foreach (\$this->buttons as \$button) {
                ++\$counter;

                if (empty(\$button[\x27primary\x27])) {
                    \$this->listMarker = \$counter;

                    break;
                }
            }

            if (\$this->listMarker <= 1 && \$this->buttonCount) {
                // Show at least one button
                \$this->listMarker = 2;
            }
        }
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function validatePriority(&\$button): void
    {
        if (!empty(\$button[\x27primary\x27])) {
            if (!isset(\$button[\x27priority\x27]) || \$button[\x27priority\x27] < 200) {
                \$button[\x27priority\x27] = 215;
            }
        } elseif (!isset(\$button[\x27priority\x27])) {
            \$button[\x27priority\x27] = 0;
        }
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function generateTextAttributes(&\$button): string
    {
        \$btnTextAttr = \x27\x27;
        if (isset(\$button[\x27btnTextAttr\x27])) {
            foreach (\$button[\x27btnTextAttr\x27] as \$k => \$v) {
                \$btnTextAttr .= \" \$k=\".\x27\"\x27.\$v.\x27\"\x27;
            }
        }

        if (isset(\$button[\x27btnTextClass\x27])) {
            \$btnTextAttr .= \x27 class=\"\x27.\$button[\x27btnTextClass\x27].\x27\"\x27;
            unset(\$button[\x27btnTextClass\x27]);
        }

        return \$btnTextAttr;
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function generateTooltipAttributes(\$button): string
    {
        \$tooltip = \x27\x27;
        if (isset(\$button[\x27tooltip\x27])) {
            \$tooltip .= \x27 data-toggle=\"tooltip\"\x27;
            if (is_array(\$button[\x27tooltip\x27])) {
                foreach (\$button[\x27tooltip\x27] as \$k => \$v) {
                    if (\x27title\x27 == \$k) {
                        \$v = \$this->translator->trans(\$v);
                    }
                    \$tooltip .= \" \$k=\".\x27\"\x27.\$v.\x27\"\x27;
                }
            } else {
                \$tooltip .= \x27 title=\"\x27.\$this->translator->trans(\$button[\x27tooltip\x27]).\x27\" data-placement=\"left\"\x27;
            }
        }

        return \$tooltip;
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function addMobileResponsiveClasses(&\$button): void
    {
        if (isset(\$button[\x27confirm\x27])) {
            \$change = &\$button[\x27confirm\x27];
        } else {
            \$change = &\$button;
        }

        // Default all text to hidden for mobile
        if (isset(\$change[\x27btnTextClass\x27])) {
            \$change[\x27btnTextClass\x27] .= \x27 hidden-xs hidden-sm\x27;
        } else {
            \$change[\x27btnTextClass\x27] = \x27hidden-xs hidden-sm\x27;
        }
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function addButtonClasses(&\$button): void
    {
        if (isset(\$button[\x27confirm\x27])) {
            \$addTo = &\$button[\x27confirm\x27];
        } else {
            \$addTo = &\$button;
        }

        if (!empty(\$addTo[\x27btnClass\x27])) {
            \$addTo[\x27attr\x27][\x27class\x27] = \$addTo[\x27btnClass\x27];
        } elseif (!isset(\$button[\x27attr\x27][\x27class\x27])) {
            // Conditional check for LOCATION_TOOLBAR_BULK_ACTIONS
            if (self::LOCATION_TOOLBAR_BULK_ACTIONS === \$this->location) {
                \$addTo[\x27attr\x27][\x27class\x27] = \x27btn btn-primary bdr-rds-0\x27;
                \$addTo[\x27attr\x27][\x27size\x27]  = \x27lg\x27;
            } else {
                \$addTo[\x27attr\x27][\x27class\x27] = \x27btn btn-tertiary\x27;
            }
        } elseif (!strstr(\$addTo[\x27attr\x27][\x27class\x27], \x27btn-\x27)) {
            \$addTo[\x27attr\x27][\x27class\x27] .= \x27 btn btn-ghost\x27;
        }

        if (self::LOCATION_PAGE_ACTIONS == \$this->location) {
            \$this->addMobileResponsiveClasses(\$addTo);
        }
    }

    /**
     * @param array<string,mixed> \$button
     */
    private function removeButtonClasses(&\$button): void
    {
        if (isset(\$button[\x27confirm\x27])) {
            \$removeFrom = &\$button[\x27confirm\x27];
        } else {
            \$removeFrom = &\$button;
        }

        if (!empty(\$removeFrom[\x27btnClass\x27])) {
            \$removeFrom[\x27attr\x27][\x27class\x27] = &\$removeFrom[\x27btnClass\x27];
        } elseif (!isset(\$removeFrom[\x27attr\x27][\x27class\x27])) {
            \$removeFrom[\x27attr\x27][\x27class\x27] = \x27\x27;
            \$removeFrom[\x27btnClass\x27]      = false;
        }

        \$search = [
            \x27btn-ghost\x27,
            \x27btn-primary\x27,
            \x27btn-success\x27,
            \x27btn-info\x27,
            \x27btn-warning\x27,
            \x27btn-danger\x27,
            \x27btn\x27,
        ];

        \$removeFrom[\x27attr\x27][\x27class\x27] = str_replace(\$search, \x27\x27, \$removeFrom[\x27attr\x27][\x27class\x27]);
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
        return "@bundles/CoreBundle/Twig/Helper/ButtonHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/ButtonHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/ButtonHelper.php");
    }
}
