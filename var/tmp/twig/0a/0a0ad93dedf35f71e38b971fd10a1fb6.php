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

/* @bundles/AssetBundle/Assets/js/asset.js */
class __TwigTemplate_2d8ae368519b8d66605cde9a472d968d extends Template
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
        yield "//AssetBundle
Mautic.assetOnLoad = function (container) {
    if (typeof mauticAssetUploadEndpoint !== \x27undefined\x27 && typeof Mautic.assetDropzone == \x27undefined\x27 && mQuery(\x27div#dropzone\x27).length) {
        Mautic.initializeDropzone();
    }
};

Mautic.assetOnUnload = function(id) {
    if (id === \x27#app-content\x27) {
        delete Mautic.assetDropzone;
    }
};

Mautic.updateRemoteBrowser = function(provider, path) {
    path = typeof path !== \x27undefined\x27 ? path : \x27\x27;

    var spinner = mQuery(\x27<i class=\"ri-loader-3-line ri-spin ri-fw\"></i>\x27);
    spinner.appendTo(\x27#tab\x27 + provider + \x27 a\x27);

    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: \"action=asset:fetchRemoteFiles&provider=\" + provider + \"&path=\" + path,
        dataType: \"json\",
        success: function (response) {
            if (response.success) {
                mQuery(\x27div#remoteFileBrowser\x27).html(response.output);

                mQuery(\x27.remote-file-search\x27).quicksearch(\x27#remoteFileBrowser .remote-file-list a\x27);
            } else {
                const flashMessage = Mautic.addErrorFlashMessage(response.message);
                Mautic.setFlashes(flashMessage);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            spinner.remove();
        }
    })
};

Mautic.selectRemoteFile = function(url) {
    mQuery(\x27#asset_remotePath\x27).val(url);
    mQuery(\x27#RemoteFileModal\x27).modal(\x27hide\x27);
};

Mautic.changeAssetStorageLocation = function() {
    if (mQuery(\x27#asset_storageLocation_0\x27).prop(\x27checked\x27)) {
        mQuery(\x27#storage-local\x27).removeClass(\x27hide\x27);
        mQuery(\x27#storage-remote\x27).addClass(\x27hide\x27);
        mQuery(\x27#remote-button\x27).addClass(\x27hide\x27);
    } else {
        mQuery(\x27#storage-local\x27).addClass(\x27hide\x27);
        mQuery(\x27#storage-remote\x27).removeClass(\x27hide\x27);
        mQuery(\x27#remote-button\x27).removeClass(\x27hide\x27);
    }
};

Mautic.initializeDropzone = function() {
    var options = {
        url: mauticAssetUploadEndpoint,
        uploadMultiple: false,
        filesizeBase: 1024,
        init: function() {
            this.on(\"addedfile\", function() {
                if (this.files[1] != null) {
                    this.removeFile(this.files[0]);
                }
            });
        }
    };

    if (typeof mauticAssetUploadMaxSize !== \x27undefined\x27) {
        options.maxFilesize = mauticAssetUploadMaxSize;
    }

    if (typeof mauticAssetUploadMaxSizeError !== \x27undefined\x27) {
        options.dictFileTooBig = mauticAssetUploadMaxSizeError;
    }

    if (typeof mauticAssetUploadExtensions !== \x27undefined\x27) {
        options.acceptedFiles = mauticAssetUploadExtensions;
    }

    if (typeof mauticAssetUploadExtensionError !== \x27undefined\x27) {
        options.dictInvalidFileType = mauticAssetUploadExtensionError;
    }

    Mautic.assetDropzone = new Dropzone(\"div#dropzone\", options);
    var preview = mQuery(\x27.preview div.text-center\x27);

    Mautic.assetDropzone.on(\"sending\", function (file, request, formData) {
        request.setRequestHeader(\x27X-CSRF-Token\x27, mauticAjaxCsrf);
        formData.append(\x27tempId\x27, mQuery(\x27#asset_tempId\x27).val());
    }).on(\"addedfile\", function (file) {
        preview.fadeOut(\x27fast\x27);
    }).on(\"success\", function (file, response, progress) {
        if (response.tmpFileName) {
            mQuery(\x27#asset_tempName\x27).val(response.tmpFileName);
        }

        var messageArea = mQuery(\x27.mdropzone-error\x27);
        if (response.error || !response.tmpFileName) {
            if (!response.error) {
                var errorText = \x27\x27;
            } else {
                var errorText = (typeof response.error == \x27object\x27) ? response.error.text : response.error;
            }

            messageArea.text(errorText);
            messageArea.closest(\x27.form-group\x27).addClass(\x27has-error\x27).removeClass(\x27is-success\x27);

            // invoke the error
            var node, _i, _len, _ref, _results;
            file.previewElement.classList.add(\x27dz-error\x27);
            _ref = file.previewElement.querySelectorAll(\x27data-dz-errormessage\x27);
            _results = [];
            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                node = _ref[_i];
                _results.push(node.textContent = errorText);
            }
            return _results;
        } else {
            messageArea.text(\x27\x27);
            messageArea.closest(\x27.form-group\x27).removeClass(\x27has-error\x27).addClass(\x27is-success\x27);
        }

        var titleInput = mQuery(\x27#asset_title\x27);
        if (file.name && !titleInput.val()) {
            titleInput.val(file.name);
        }

        if (file.name) {
            mQuery(\x27#asset_originalFileName\x27).val(file.name);
        }
    }).on(\"error\", function (file, response) {
        preview.fadeIn(\x27fast\x27);
        var messageArea = mQuery(\x27.mdropzone-error\x27);

        // Dropzone error is just a text in the response var
        if (typeof response == \"string\") {
            response = {\x27error\x27: response};
        }

        if (response.error) {
            if (!response.error) {
                var errorText = \x27\x27;
            } else {
                var errorText = (typeof response.error == \x27object\x27) ? response.error.text : response.error;
            }

            messageArea.text(errorText);
            messageArea.closest(\x27.form-group\x27).addClass(\x27has-error\x27).removeClass(\x27is-success\x27);

            // invoke the error
            var node, _i, _len, _ref, _results;
            file.previewElement.classList.add(\x27dz-error\x27);
            _ref = file.previewElement.querySelectorAll(\x27[data-dz-errormessage]\x27);
            _results = [];
            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                node = _ref[_i];
                _results.push(node.textContent = errorText);
            }
            return _results;
        }
    }).on(\"thumbnail\", function (file, url) {
        if (file.accepted === true) {
            var extension = file.name.substr((file.name.lastIndexOf(\x27.\x27) +1)).toLowerCase();
            var previewContent = \x27\x27;

            if (mQuery.inArray(extension, [\x27jpg\x27, \x27jpeg\x27, \x27gif\x27, \x27png\x27]) !== -1) {
                previewContent = mQuery(\x27<img />\x27).addClass(\x27img-thumbnail\x27).attr(\x27src\x27, url);
            } else if (extension === \x27pdf\x27) {
                previewContent = mQuery(\x27<iframe />\x27).attr(\x27src\x27, url);
            }

            preview.empty().html(previewContent);
            preview.fadeIn(\x27fast\x27);
        }

    });
}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/AssetBundle/Assets/js/asset.js";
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
        return new Source("", "@bundles/AssetBundle/Assets/js/asset.js", "/var/www/html/mautic/app/bundles/AssetBundle/Assets/js/asset.js");
    }
}
