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

/* @themes/fresh-center/js/parallax-element.js */
class __TwigTemplate_ffff31bfbae011f0005cdee966c165d4 extends Template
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
        yield "/*!
 * parallax-element.js
 * jQuery plugin to add parallax effect to individual elements
 * @author  Shaun M. Baer
 * @url     https://github.com/iamhexcoder/parallax-element
 * @license MIT
 */
(function( \$, window, document, undefined ) { \$.fn.parallaxElement = function(options) {
/*! requestAnimationFrame Polyfill via Paul Irish: https://gist.github.com/paulirish/1579671 */
  (function() {
    var lastTime = 0;
    var vendors = [\x27ms\x27, \x27moz\x27, \x27webkit\x27, \x27o\x27];
    for(var x = 0; x < vendors.length && !window.requestAnimationFrame; ++x) {
      window.requestAnimationFrame  = window[vendors[x]+\x27RequestAnimationFrame\x27];
      window.cancelAnimationFrame   = window[vendors[x]+\x27CancelAnimationFrame\x27] ||
                                      window[vendors[x]+\x27CancelRequestAnimationFrame\x27];
    }
    if (!window.requestAnimationFrame) {
      window.requestAnimationFrame = function(callback, element) {
        var currTime = new Date().getTime();
        var timeToCall = Math.max(0, 16 - (currTime - lastTime));
        var id = window.setTimeout(function() { callback(currTime + timeToCall); },
                 timeToCall);
        lastTime = currTime + timeToCall;
        return id;
      };
    }
    if (!window.cancelAnimationFrame) {
      window.cancelAnimationFrame = function(id) {
        clearTimeout(id);
      };
    }
  }());
/*! end requestAnimationFrame Polyfill */
  var defaults = {
    defaultSpeed:  0.2,   
    useOffset:     true,  
    defaultOffset: 200,   
    disableMobile: false, 
    minWidth:      false  
  };
  var opts = \$.extend( {}, defaults, options );
  if( opts.disableMobile && /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
    return false;
  }
  var windowYOffset = window.pageYOffset;
  var winHeight     = \"innerHeight\" in window ? window.innerHeight : document.documentElement.offsetHeight;
  var winWidth      = \"innerWidth\" in window ? window.innerWidth : document.documentElement.clientWidth;
  var navToggle     = \$(\x27#filter-toggle\x27);
  var winBottom     = (windowYOffset + winHeight);
  var body          = document.body;
  var html          = document.documentElement;
  var docHeight     = Math.max( body.scrollHeight, body.offsetHeight,
                      html.clientHeight, html.scrollHeight, html.offsetHeight );
  \$(window).on(\x27resize\x27, function(){
    winHeight = \"innerHeight\" in window ? window.innerHeight : document.documentElement.offsetHeight;
    winWidth  = window.innerWidth;
    docHeight = Math.max( body.scrollHeight, body.offsetHeight,
                    html.clientHeight, html.scrollHeight, html.offsetHeight );
  });
  function runScrollElement(el) {
    var thisTop = el.offset().top;
    if( opts.useOffset && thisTop - opts.defaultOffset > ( winBottom ) ) {
      return false;
    }
    var speed = el.attr(\x27data-speed\x27) ? ( el.attr(\x27data-speed\x27) * -1 ) : ( opts.defaultSpeed * -1 );
    var val;
    if(el.hasClass(\x27scroll-start-zero\x27)) {
      val = ( windowYOffset * speed );
    } else {
      val = ( ( windowYOffset - thisTop ) + ( winHeight / 2 ) ) * speed;
    }
    if(val > docHeight) {
      val = docHeight;
    }
    var styleVal = \x27translate3d( 0px, \x27 + val + \x27px, 0px)\x27;
    el.css({
      \"-webkit-transform\": styleVal,
      \"-moz-transform\": styleVal,
      \"-ms-transform\": styleVal,
      \"-o-transform\": styleVal,
      \"transform\": styleVal
    });
  }
  var scrollEls = [];
  this.each( function(i) {
    scrollEls.push( \$(this) );
  });
  window.addEventListener(\"load\", function(){
    if ( opts.minWidth && opts.minWidth > winWidth ) {
      \$(this).removeAttr(\x27style\x27);
      return false;
    }
    \$.each(scrollEls, function(i, el) {
      windowYOffset = window.pageYOffset;
      winBottom     = (windowYOffset + winHeight);
      runScrollElement(el);
    });
  });
  return document.addEventListener(\x27scroll\x27, function(){
    if( opts.minWidth && opts.minWidth > winWidth ) {
      \$(this).removeAttr(\x27style\x27);
      return false;
    }
    \$.each(scrollEls, function(i, el) {
      windowYOffset = window.pageYOffset;
      winBottom     = (windowYOffset + winHeight);
      window.requestAnimationFrame( function() {
        runScrollElement(el);
      });
    });
  });
}; }( jQuery, window, document ));";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/fresh-center/js/parallax-element.js";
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
        return new Source("", "@themes/fresh-center/js/parallax-element.js", "/var/www/html/mautic/themes/fresh-center/js/parallax-element.js");
    }
}
