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

/* @bundles/CoreBundle/Assets/js/11.editor.js */
class __TwigTemplate_0bea720c4dfbe9af1dec503e190e21ea extends Template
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
        yield "Mautic.builderTokensForCkEditor = {};
Mautic.builderTokens = {};
Mautic.dynamicContentTokens = {};
Mautic.builderTokensRequestInProgress = false;
Mautic.imageManagerLoadURL = mauticBaseUrl + \x27s/file/list\x27;
Mautic.imageUploadURL = mauticBaseUrl + \x27s/file/upload\x27;
Mautic.imageManagerDeleteURL = mauticBaseUrl + \x27s/file/delete\x27;
Mautic.elfinderURL = mauticBaseUrl + \x27elfinder\x27;

/**
 * Initialize AtWho dropdown.
 *
 * @param element jQuery element
 * @param method  method to get the tokens from
 */
Mautic.initAtWho = function(element, method) {
    // Avoid to request the tokens if not necessary
    if (Mautic.builderTokensRequestInProgress) {
        // Wait till previous request finish
        var intervalID = setInterval(function(){
            if (!Mautic.builderTokensRequestInProgress) {
                clearInterval(intervalID);
                Mautic.configureAtWho(element, method);
            }
        }, 500);
    } else {
        Mautic.configureAtWho(element, method);
    }
};

/**
 * Initialize AtWho dropdown.
 *
 * @param element jQuery element
 * @param method  method to get the tokens from
 */
Mautic.configureAtWho = function(element, method) {
    Mautic.getTokens(method, function(tokens) {
        element.atwho(\x27destroy\x27);

        Mautic.configureDynamicContentAtWhoTokens();

        // Add the dynamic content tokens
        mQuery.extend(tokens, Mautic.dynamicContentTokens);

        element.atwho({
            at: \x27{\x27,
            displayTpl: \x27<li>\${name} <small>\${id}</small></li>\x27,
            insertTpl: \"\${id}\",
            editableAtwhoQueryAttrs: {\"data-fr-verified\": true},
            data: mQuery.map(tokens, function(value, i) {
                return {\x27id\x27:i, \x27name\x27:value};
            }),
            acceptSpaceBar: true
        });
    });
};

/**
 * Download the tokens
 *
 * @param method to fetch the tokens from
 * @param callback(tokens) to call when finished
 */
Mautic.getTokens = function(method, callback) {
    // Check if the builderTokens var holding the tokens was already loaded
    if (!mQuery.isEmptyObject(Mautic.builderTokens)) {
        return callback(Mautic.builderTokens);
    }

    Mautic.builderTokensRequestInProgress = true;

    // OK, let\x27s fetch the tokens.
    mQuery.ajax({
        url: mauticAjaxUrl,
        data: \x27action=\x27 + method,
        success: function (response) {
            if (typeof response.tokens === \x27object\x27) {

                // store the tokens to the session storage
                Mautic.builderTokens = response.tokens;

                // return the callback with tokens
                callback(response.tokens);
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            Mautic.builderTokensRequestInProgress = false;
        }
    });
};

/**
 * Append dynamic content tokens to at who
 */
Mautic.configureDynamicContentAtWhoTokens = function() {
    Mautic.dynamicContentTokens = {};

    var dynamicContentTabs = mQuery(\x27#dynamicContentTabs\x27);

    if (dynamicContentTabs.length === 0 && window.parent) {
        dynamicContentTabs = mQuery(window.parent.document.getElementById(\x27dynamicContentTabs\x27));
    }

    if (dynamicContentTabs.length) {
        dynamicContentTabs.find(\x27a[data-toggle=\"tab\"]\x27).each(function () {
            var tokenText = mQuery(this).text();
            var prototype = \x27{dynamiccontent=\"__tokenName__\"}\x27;
            var newOption = prototype.replace(/__tokenName__/g, tokenText);

            Mautic.dynamicContentTokens[newOption] = tokenText;
        });
    }
};

Mautic.insertHtmlInEditor = function (obj, html) {
    const ckEditor = ckEditors.get(obj[0]);
    const viewFragment = ckEditor.data.processor.toView(html);
    const modelFragment = ckEditor.data.toModel(viewFragment);

    ckEditor.model.change(writer => {
        const insertPosition = ckEditor.model.document.selection.getFirstPosition();
        writer.insert(modelFragment, insertPosition);
    });
};

Mautic.MentionLinks =  function (editor) {

    editor.conversion.for( \x27upcast\x27 ).elementToAttribute( {
        view: {
            name: \x27span\x27,
            key: \x27data-fr-verified\x27,
            classes: \x27atwho-inserted\x27
        },
        model: {
            key: \x27mention\x27,
            value: viewItem => editor.plugins.get( \x27Mention\x27 ).toMentionAttribute( viewItem )
        },
        converterPriority: \x27high\x27
    } );

    editor.conversion.for( \x27downcast\x27 ).attributeToElement( {
        model: \x27mention\x27,
        view: ( modelAttributeValue, { writer } ) => {
            if ( !modelAttributeValue ) {
                return;
            }

            return writer.createAttributeElement( \x27span\x27, {
                class: \x27atwho-inserted\x27,
                \x27data-fr-verified\x27: true
            }, {
                priority: 20,
                id: modelAttributeValue.uid
            } );
        },
        converterPriority: \x27high\x27

    } );
}

/*
 * Customizes the way the list of user suggestions is displayed.
 *
 * @deprecated: will be removed in M6
 */
Mautic.customItemRenderer = function (item) {
    let tokenId = item.id;
    let tokenName = item.name;
    const itemElement = document.createElement( \x27span\x27 );
    const idElement = document.createElement( \x27span\x27 );
    idElement.classList.add( \x27custom-item-id\x27 );
    itemElement.classList.add( \x27custom-item\x27 );

    if (tokenName.startsWith(\x27a:\x27)) {
        tokenName = tokenName.substring(2);
    }

    if (tokenId.match(/dwc=/i)){
        const tn = tokenId.substr(5, tokenId.length - 6);
        tokenName = tokenName + \x27 (\x27 + tn + \x27)\x27;
    } else if (tokenId.match(/contactfield=company/i) && !tokenName.match(/company/i)){
        tokenName = \x27Company \x27 + tokenName;
    }

    itemElement.textContent = tokenName;
    idElement.textContent = tokenId;
    itemElement.appendChild( idElement );
    return itemElement;
}

/*
 * @deprecated: will be removed in M6
 */
Mautic.getFeedItems = function (queryText) {
    return new Promise( resolve => {
        setTimeout( () => {
            const itemsToDisplay = Mautic.builderTokensForCkEditor
                .filter( isItemMatching )
                .slice( 0, 5 );
            resolve( itemsToDisplay );
        }, 100 );
    } );

    function isItemMatching(item) {
        const searchString = queryText.toLowerCase();
        return (
            item.name.toLowerCase().includes( searchString ) ||
            item.id.toLowerCase().includes( searchString )
        );
    }
}

Mautic.getTokensForPlugIn = function(method) {
    method = typeof method != \x27undefined\x27 ? method : \x27page:getBuilderTokens\x27;
    // OK, let\x27s fetch the tokens.
    mQuery.ajax({
        url: mauticAjaxUrl,
        data: \x27action=\x27 + method,
        async: false,
        success: function (response) {
            if (typeof response.tokens === \x27object\x27) {
                Mautic.builderTokens = response.tokens;
                Mautic.configureDynamicContentAtWhoTokens();
                mQuery.extend(Mautic.builderTokens, Mautic.dynamicContentTokens);
                Mautic.builderTokensForCkEditor = mQuery.map(Mautic.builderTokens, function(value, i) {
                    return {\x27id\x27:i, \x27name\x27:value};
                });
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        },
        complete: function() {
            Mautic.builderTokensRequestInProgress = false;
        }
    });
    return Mautic.builderTokensForCkEditor;
};

Mautic.getCKEditorFonts = function(fonts) {
    fonts = Array.isArray(fonts) ? fonts : [];
    const CKEditorFonts = [];

    for (let i = 0; i < fonts.length; i++) {
        if (\x27undefined\x27 != typeof fonts[i].font) {
            CKEditorFonts.push(fonts[i].font);
        }
    }

    return CKEditorFonts;
}

Mautic.ConvertFieldToCkeditor  = function(textarea, ckEditorToolbarOptions) {
    if (ckEditors.has( textarea[0] ))
    {
        ckEditors.get( textarea[0] ).destroy();
        ckEditors.delete( textarea[0] )
    }
    const tokenCallback = textarea.attr(\x27data-token-callback\x27);
    Mautic.InitCkEditor(textarea, Mautic.GetCkEditorConfigOptions(ckEditorToolbarOptions, tokenCallback, textarea));
}

Mautic.GetCkEditorConfigOptions  = function(ckEditorToolbarOptions, tokenCallback, textarea = null) {
    const defaultOptions = [\x27undo\x27, \x27redo\x27, \x27|\x27, \x27bold\x27, \x27italic\x27, \x27underline\x27, \x27heading\x27, \x27fontfamily\x27, \x27fontsize\x27, \x27fontColor\x27, \x27fontBackgroundColor\x27, \x27alignment\x27, \x27numberedList\x27, \x27bulletedList\x27, \x27blockQuote\x27, \x27removeFormat\x27, \x27link\x27, \x27ckfinder\x27, \x27mediaEmbed\x27, \x27insertTable\x27, \x27sourceEditing\x27];
    const ckEditorToolbar = typeof ckEditorToolbarOptions != \"undefined\" && ckEditorToolbarOptions.length > 0 ? ckEditorToolbarOptions : defaultOptions;
    const ckEditorColors = [
        { color: \x27#000000\x27, label: \x27Black\x27 },
        { color: \x27#4d4d4d\x27, label: \x27Dim grey\x27 },
        { color: \x27#999999\x27, label: \x27Grey\x27 },
        { color: \x27#e6e6e6\x27, label: \x27Light grey\x27 },
        { color: \x27#ffffff\x27, label: \x27White\x27, hasBorder: true },
        { color: \x27#e64c4c\x27, label: \x27Red\x27 },
        { color: \x27#e6994c\x27, label: \x27Orange\x27 },
        { color: \x27#e6e64c\x27, label: \x27Yellow\x27 },
        { color: \x27#99e64c\x27, label: \x27Light green\x27 },
        { color: \x27#4ce64c\x27, label: \x27Green\x27 },
        { color: \x27#4ce699\x27, label: \x27Aquamarine\x27 },
        { color: \x27#4ce6e6\x27, label: \x27Turquoise\x27 },
        { color: \x27#4c99e6\x27, label: \x27Light blue\x27 },
        { color: \x27#4c4ce6\x27, label: \x27Blue\x27 },
        { color: \x27#994ce6\x27, label: \x27Purple\x27 }
    ];
    const allowFullHtml = textarea && typeof textarea.attr(\x27allow-full-html\x27) !== \x27undefined\x27;
    const ckEditorOption = {
        toolbar: {
            items: ckEditorToolbar,
            shouldNotGroupWhenFull: true
        },
        fontFamily: {
            options: Mautic.getCKEditorFonts(mauticEditorFonts),
            shouldNotGroupWhenFull: true
        },
        fontSize: {
            options: [8, 9, 10, 11, 12, 14, 18, 24, 30, 36, 48, 72],
            supportAllValues : true
        },
        fontColor: {
            // Use \x27hex\x27 format for output instead of \x27hsl\x27 as it causes problems in emails
            colorPicker: {
                format: \x27hex\x27
            },
            colors: ckEditorColors
        },
        fontBackgroundColor: {
            // Use \x27hex\x27 format for output instead of \x27hsl\x27 as it causes problems in emails
            colorPicker: {
                format: \x27hex\x27
            },
            colors: ckEditorColors
        },
        link: {
            allowCreatingEmptyLinks: true, // allow creation of empty links, as it was before the 14.x update of cke5
            decorators: {
                // based on: https://ckeditor.com/docs/ckeditor5/latest/features/link.html#adding-target-and-rel-attributes-to-external-links
                openInNewTab: {
                    mode: \x27manual\x27,
                    label: \x27Open in a new tab\x27,
                    attributes: {
                        target: \x27_blank\x27,
                        rel: \x27noopener noreferrer\x27
                    }
                }
            },
            // You can use `s?` suffix like below to allow both `http` and `https` protocols at the same time.
            allowedProtocols: [ \x27https?\x27, \x27tel\x27, \x27sms\x27, \x27sftp\x27, \x27smb\x27, \x27slack\x27 ]
        },
        htmlSupport: {
            fullPage: {
                allowRenderStylesFromHead: allowFullHtml
            },
            allow: allowFullHtml ? [
                {
                    // Allow all HTML elements
                    name: /.*/,
                    attributes: true,
                    classes: true,
                    styles: true
                }
            ] : [
                {
                    name: /^(a|span)\$/,
                    attributes: true,
                    classes: true,
                    styles: true
                }
            ],
        },
    };


    mQuery.extend(ckEditorOption, {
        autosave: {
            save( editor ) {
                editor.updateSourceElement();
            }
        }
    });

    if (ckEditorToolbar.indexOf(\x27ckfinder\x27) > -1)
    {
        mQuery.extend(ckEditorOption, {
            ckfinder: {
                uploadUrl: Mautic.imageUploadURL+\x27?editor=ckeditor\x27
            },
            image: {
                toolbar: [
                    \x27imageResize\x27,
                    \x27imageTextAlternative\x27,
                    \x27|\x27,
                    \x27imageStyle:inline\x27,
                    \x27imageStyle:block\x27,
                    \x27imageStyle:side\x27,
                    \x27|\x27,
                    \x27linkImage\x27
                ],
            }
        });
    } else {
        mQuery.extend(ckEditorOption, {
            removePlugins: [\"Image\", \"ImageCaption\", \"ImageInsert\", \"ImageResize\", \"ImageStyle\", \"ImageToolbar\", \"AutoImage\", \"ImageInline\"]
        });
    }

    if (ckEditorToolbar.indexOf(\x27insertTable\x27) > -1)
    {
        mQuery.extend(ckEditorOption, {
            table: {
                contentToolbar: [
                    \x27tableColumn\x27,
                    \x27tableRow\x27,
                    \x27mergeTableCells\x27
                ]
            }
        });
    }

    if (ckEditorToolbar.indexOf(\x27TokenPlugin\x27) > -1)
    {
        const tokens = Mautic.getTokensForPlugIn(tokenCallback);
        mQuery.extend(ckEditorOption, {
            extraPlugins: [Mautic.MentionLinks],
            dynamicTokenLabel: \x27Insert token\x27,
            dynamicToken: tokens,
            mention: {
                feeds: [
                    {
                        marker: \x27{\x27,
                        feed: Mautic.getFeedItems,
                        itemRenderer: Mautic.customItemRenderer
                    }
                ]
            }
        });
    }
    return ckEditorOption;
}

Mautic.InitCkEditor  = function(textarea, options) {
    ClassicEditor
        .create( textarea[0], options)
        .then( editor => {
            ckEditors.set( textarea[0], editor);
            if (textarea.hasClass(\x27editor-advanced\x27) || textarea.hasClass(\x27editor-basic-fullpage\x27)) {
                editor.editing.view.document.on(\x27change:isFocused\x27, (evt, data, isFocused) => {
                    Mautic.showChangeThemeWarning = isFocused;
                });
            }

            const ckf = editor.commands.get(\x27ckfinder\x27);
            if (ckf) {
                ckf.execute = () => {
                    const width = screen.width * 0.7;
                    const height = screen.height * 0.7;
                    const iLeft = (screen.width - width) / 2 ;
                    const iTop = (screen.height - height) / 2 ;
                    let sOptions = \"toolbar=no,status=no,resizable=yes,dependent=yes\" ;
                    sOptions += \",width=\" + width ;
                    sOptions += \",height=\" + height ;
                    sOptions += \",left=\" + iLeft ;
                    sOptions += \",top=\" + iTop ;
                    const elPopup = window.open( Mautic.elfinderURL+ \x27?editor=ckeditor\x27, \"BrowseWindow\", sOptions ) ;
                    elPopup.addEventListener(\x27load\x27, function(){
                        elPopup.editor = editor;
                    });
                };
            }
        } )
        .catch( err => {
            console.error( err.stack );
        } );
}

window.document.ckEditorInsertImages = function(editor, imageUrl) {
    const ntf = editor.plugins.get(\x27Notification\x27),
        i18 = editor.locale.t,
        imgCmd = editor.commands.get(\x27imageUpload\x27);

    if (!imgCmd.isEnabled) {
        ntf.showWarning(i18(\x27Could not insert image at the current position.\x27), {
            title: i18(\x27Inserting image failed\x27),
            namespace: \x27ckfinder\x27
        });
        return;
    }
    editor.execute(\x27imageInsert\x27, { source: imageUrl });
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/11.editor.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/11.editor.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/11.editor.js");
    }
}
