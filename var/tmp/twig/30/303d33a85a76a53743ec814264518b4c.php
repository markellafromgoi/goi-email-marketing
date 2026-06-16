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

/* @bundles/CoreBundle/Assets/js/5.variant.js */
class __TwigTemplate_d4f5600be9582d199570644811243793 extends Template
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
        yield "Mautic.getAbTestWinnerForm = function(bundle, formName, abKey) {
    if (abKey && mQuery(abKey).val() && mQuery(abKey).closest(\x27.form-group\x27).hasClass(\x27has-error\x27)) {
        mQuery(abKey).closest(\x27.form-group\x27).removeClass(\x27has-error\x27);
        if (mQuery(abKey).next().hasClass(\x27help-block\x27)) {
            mQuery(abKey).next().remove();
        }
    }

    Mautic.activateLabelLoadingIndicator(formName+\x27_variantSettings_winnerCriteria\x27);
    var id    = mQuery(\x27#\x27+formName+\x27_sessionId\x27).val();
    var query = \"action=\"+bundle+\":getAbTestForm&abKey=\" + mQuery(abKey).val() + \"&id=\" + id;

    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (typeof response.html != \x27undefined\x27) {
                if (mQuery(\x27#\x27+formName+\x27_variantSettings_properties\x27).length) {
                    mQuery(\x27#\x27+formName+\x27_variantSettings_properties\x27).replaceWith(response.html);
                } else {
                    mQuery(\x27#\x27+formName+\x27_variantSettings\x27).append(response.html);
                }

                if (response.html != \x27\x27) {
                    Mautic.onPageLoad(\x27#\x27+formName+\x27_variantSettings_properties\x27, response);
                }
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            Mautic.removeLabelLoadingIndicator();
        }
    });
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/5.variant.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/5.variant.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/5.variant.js");
    }
}
