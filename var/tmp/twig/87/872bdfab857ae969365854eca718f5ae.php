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

/* @bundles/CoreBundle/Assets/js/libraries/3c.bootstrap-overflow-tabs.js */
class __TwigTemplate_cad621d3122170a78fab5115975189c4 extends Template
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
        yield "// Mautic note: coming from https://github.com/tomiford/bootstrap-overflow-navs and is not a library installable via npm.
/* ===================================================
 * bootstrap-overflow-navs.js v0.4
 * ===================================================
 * Copyright 2012-15 Michael Langford, Evan Owens
 *
 * Licensed under the Apache License, Version 2.0 (the \"License\");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an \"AS IS\" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 * ========================================================== */

+function (\$) { \"use strict\";
    /**
     * options:
     *\t\tmore - translated \"more\" text
     *\t\toffset - dimension that needs to be subtracted from the parent div dimension
     */
    \$.fn.overflowNavs = function(options) {
        // Create a handle to our ul menu
        // @todo Implement some kind of check to make sure there is only one?  If we accidentally get more than one
        // then strange things happen
        var ul = \$(this);

        // This should work with all navs, not just the navbar, so you should be able to pass a parent in
        var parent     = \$(this).closest(options.parent);
        var isVertical = \$(this).hasClass(\x27tabs-left\x27) || \$(this).hasClass(\x27tabs-right\x27);

        if (!options.offset) {
            options.offset = {};
        }

        if (!isVertical) {
            \$(ul).css(
                {
                    \x27height\x27: \x2742px\x27,
                    \x27overflow-y\x27: \x27hidden\x27
                }
            );
        }

        // Check if it is a navbar and twitter bootstrap collapse is in use
        var collapse = \$(\x27div.nav-collapse\x27).length; // Boostrap < 2
        if(!collapse) {
            var collapse = \$(\x27div.navbar-collapse\x27).length; // Boostrap > 2
        }

        // Check if bootstrap navbar is collapsed (mobile)
        if(collapse) {
            var collapsed = \$(\x27.btn-navbar\x27).is(\":visible\"); // Boostrap < 2
            if(!collapsed) {
                var collapsed = \$(\x27.navbar-toggle\x27).is(\":visible\"); // Boostrap > 2
            }
        }
        else {
            var collapsed = false;
        }

        // Only process dropdowns if not collapsed
        if(collapsed === false) {

            // Get dimension of the navbar parent so we know how much room we have to work with
            var parent_dimension = (isVertical) ? \$(parent).height() - (options.offset.height ? parseInt(options.offset.height) : 0) : \$(parent).width() - (options.offset.width ? parseInt(options.offset.width) : 0);

            // Find an already existing .overflow-nav dropdown
            var dropdown = \$(\x27li.overflow-nav\x27, ul);

            // Create one if none exists
            if (! dropdown.length) {
                dropdown = \$(\x27<li class=\"overflow-nav dropdown\"></li>\x27);
                if (!isVertical) {
                    dropdown.addClass(\x27pull-right\x27);
                }
                dropdown.append(\$(\x27<a class=\"dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\"><span class=\"overflow-count\"></span><b class=\"caret\"></b></a>\x27));
                dropdown.append(\$(\x27<ul class=\"dropdown-menu\"></ul>\x27));
            }

            // Get the dimension of the navbar, need to add together <li>s as the ul wraps in bootstrap
            var dimension = (isVertical) ? 42 : 100;
            ul.children(\x27li\x27).not(\x27li.dropdown\x27).each(function() {
                dimension += (isVertical) ? \$(this).outerHeight(true) : \$(this).outerWidth(true);
            });

            // Window is shrinking
            if (dimension >= parent_dimension) {
                // Loop through each non-dropdown li in the ul menu from right to left (using .get().reverse())
                \$(\$(\x27li\x27, ul).not(\x27.dropdown\x27).get().reverse()).each(function() {
                    // Get the dimension of the navbar
                    var dimension = (isVertical) ? 42 : 100; // Allow for padding
                    ul.children(\x27li\x27).each(function() {
                        var \$this = \$(this);
                        dimension += (isVertical) ? \$this.outerHeight(true) : \$this.outerWidth(true);
                    });
                    // Count tabs in the drop down as well
                    if (dimension >= parent_dimension) {
                        // Remember the original dimension so that we can restore as the window grows
                        \$(this).attr(\x27data-original-dimension\x27, (isVertical) ? \$(this).outerHeight(true) : \$(this).outerWidth(true));
                        // Move the rightmost item to top of dropdown menu if we are running out of space
                        dropdown.children(\x27ul.dropdown-menu\x27).prepend(this);
                    }
                    // @todo on shrinking resize some menu items are still in drop down when bootstrap mobile navigation is displaying
                });
            }

            // Window is growing
            else {
                // We used to just look at the first one, but this doesn\x27t work when the window is maximized
                //var dropdownFirstItem = dropdown.children(\x27ul.dropdown-menu\x27).children().first();
                dropdown.children(\x27ul.dropdown-menu\x27).children().each(function() {
                    dimension += parseInt(\$(this).attr(\x27data-original-dimension\x27));
                    if (dimension < parent_dimension) {
                        // Restore the topmost dropdown item to the main menu
                        dropdown.before(this);
                    }
                    else {
                        // If the topmost item can\x27t be restored, don\x27t look any further
                        return false;
                    }
                });
            }

            // Remove or add dropdown depending on whether or not it contains menu items
            if (! dropdown.children(\x27ul.dropdown-menu\x27).children().length) {
                dropdown.remove();
            }
            else {
                // Append new dropdown menu to main menu iff it doesn\x27t already exist
                if (! ul.children(\x27li.overflow-nav\x27).length) {
                    ul.append(dropdown);
                }
            }
        } else {
            // Find an already existing .overflow-nav dropdown
            var dropdown = \$(\x27li.overflow-nav\x27, ul);
            if (dropdown.length) {
                // Restore dropdown items to the main menu
                dropdown.children(\x27ul.dropdown-menu\x27).children().each(function() {
                    dropdown.before(this);
                });
                // Remove the dropdown menu
                dropdown.remove();
            }
        }

        // Update overflow tab count
        dropdown.find(\x27.dropdown-toggle .overflow-count\x27).text(dropdown.find(\x27ul.dropdown-menu li\x27).length+\" \"+options.more);

        if (isVertical) {
            dropdown.find(\x27ul.dropdown-menu\x27).css(\x27width\x27, \x27100%\x27);
        }

        if (!isVertical) {
            \$(ul).css(
                {
                    \x27height\x27: \x27auto\x27,
                    \x27overflow-y\x27: \x27inherit\x27
                }
            );
        }
    };

}(window.jQuery);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/libraries/3c.bootstrap-overflow-tabs.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/libraries/3c.bootstrap-overflow-tabs.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/libraries/3c.bootstrap-overflow-tabs.js");
    }
}
