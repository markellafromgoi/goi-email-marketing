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

/* @bundles/CoreBundle/Assets/js/13.versioning.js */
class __TwigTemplate_6348019523c0448a6c8fdcc12a943e0d extends Template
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
        yield "Mautic.contentVersions = {};
Mautic.versionNamespace = \x27\x27;
Mautic.currentContentVersion = -1;

/**
 * Setup versioning for the given namespace
 *
 * @param undoCallback function
 * @param redoCallback function
 * @param namespace
 */
Mautic.prepareVersioning = function (undoCallback, redoCallback, namespace) {
    // Check if localStorage is supported and if not, disable undo/redo buttons
    if (!Mautic.isLocalStorageSupported()) {
        mQuery(\x27.btn-undo\x27).prop(\x27disabled\x27, true);
        mQuery(\x27.btn-redo\x27).prop(\x27disabled\x27, true);

        return;
    }

    mQuery(\x27.btn-undo\x27)
        .prop(\x27disabled\x27, false)
        .on(\x27click\x27, function() {
            Mautic.undoVersion(undoCallback);
        });

    mQuery(\x27.btn-redo\x27)
        .prop(\x27disabled\x27, false)
        .on(\x27click\x27, function() {
            Mautic.redoVersion(redoCallback);
        });

    Mautic.currentContentVersion = -1;

    if (!namespace) {
        namespace = window.location.href;
    }

    if (typeof Mautic.contentVersions[namespace] == \x27undefined\x27) {
        Mautic.contentVersions[namespace] = [];
    }

    Mautic.versionNamespace = namespace;

    console.log(namespace);
};

/**
 * Clear versioning
 *
 * @param namespace
 */
Mautic.clearVersioning = function () {
    if (!Mautic.versionNamespace) {
        throw \x27Versioning not configured\x27;
    }

    if (typeof Mautic.contentVersions[Mautic.versionNamespace] !== \x27undefined\x27) {
        delete Mautic.contentVersions[Mautic.versionNamespace];
    }

    Mautic.versionNamespace = \x27\x27;
    Mautic.currentContentVersion = -1;
};

/**
 * Store a version
 *
 * @param content
 */
Mautic.storeVersion = function(content) {
    if (!Mautic.versionNamespace) {
        throw \x27Versioning not configured\x27;
    }

    // Store the content
    Mautic.contentVersions[Mautic.versionNamespace].push(content);

    // Set the current location to the latest spot
    Mautic.currentContentVersion = Mautic.contentVersions[Mautic.versionNamespace].length;
};

/**
 * Decrement a version
 *
 * @param callback
 */
Mautic.undoVersion = function(callback) {
    console.log(\x27undo\x27);
    if (!Mautic.versionNamespace) {
        throw \x27Versioning not configured\x27;
    }

    if (Mautic.currentContentVersion < 0) {
        // Nothing to undo

        return;
    }

    var version = Mautic.currentContentVersion - 1;
    if (Mautic.getVersion(version, callback)) {
        --Mautic.currentContentVersion;
    };
};

/**
 * Increment a version
 *
 * @param callback
 */
Mautic.redoVersion = function(callback) {
    console.log(\x27redo\x27);
    if (!Mautic.versionNamespace) {
        throw \x27Versioning not configured\x27;
    }

    if (Mautic.currentContentVersion < 0 || Mautic.contentVersions[Mautic.versionNamespace].length === Mautic.currentContentVersion) {
        // Nothing to redo

        return;
    }

    var version = Mautic.currentContentVersion + 1;
    if (Mautic.getVersion(version, callback)) {
        ++Mautic.currentContentVersion;
    };
};

/**
 * Check for a given version and execute callback
 *
 * @param version
 * @param command
 * @returns {boolean}
 */
Mautic.getVersion = function(version, callback) {
    var content = false;
    if (typeof Mautic.contentVersions[Mautic.versionNamespace][version] !== \x27undefined\x27) {
        content = Mautic.contentVersions[Mautic.versionNamespace][version];
    }

    if (false !== content && typeof callback == \x27function\x27) {
        callback(content);

        return true;
    }

    return false;
};";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/13.versioning.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/13.versioning.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/13.versioning.js");
    }
}
