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

/* @bundles/InstallBundle/Assets/install/install.js */
class __TwigTemplate_f482068c7ab594c966e55a8cefb5457f extends Template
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
        yield "var MauticLang = {};
var MauticInstaller = {
    showWaitMessage: function(event) {
        event.preventDefault();

        if (mQuery(\x27#waitMessage\x27).length) {
            mQuery(\x27#stepNavigation\x27).addClass(\x27hide\x27);
            mQuery(\x27#waitMessage\x27).removeClass(\x27hide\x27);
        }

        mQuery(\x27.btn-next\x27).prop(\x27disabled\x27, true);
        mQuery(\x27.btn-next\x27).html(\x27<i class=\\\"ri-loader-3-line ri-spin ri-fw\\\"></i>Please wait...\x27);

        setTimeout(function () {
            mQuery(\x27form\x27).submit();
        }, 10);
    },

    toggleBackupPrefix: function() {
        if (mQuery(\x27#install_doctrine_step_backup_tables_0\x27).prop(\x27checked\x27)) {
        mQuery(\x27#backupPrefix\x27).addClass(\x27hide\x27);
        } else {
        mQuery(\x27#backupPrefix\x27).removeClass(\x27hide\x27);
        }
    }
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/InstallBundle/Assets/install/install.js";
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
        return new Source("", "@bundles/InstallBundle/Assets/install/install.js", "/var/www/html/mautic/app/bundles/InstallBundle/Assets/install/install.js");
    }
}
