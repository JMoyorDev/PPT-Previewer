define(['jquery'], function($) {
    'use strict';

    var assetspromise;
    var vendorpath = M.cfg.wwwroot + '/mod/pptpreviewer/vendor/pptxjs/';

    /**
     * Load a legacy script as a global instead of registering it as an AMD module.
     *
     * @param {string} filename Script file under the vendor directory.
     * @return {object} A jQuery promise.
     */
    function loadGlobalScript(filename) {
        return $.ajax({
            url: vendorpath + filename,
            dataType: 'text',
            cache: true
        }).then(function(source) {
            var amddefine = window.define;
            try {
                window.define = undefined;
                $.globalEval(source);
            } finally {
                window.define = amddefine;
            }
        });
    }

    /**
     * Load the PPTX.js dependencies in order, without loading another jQuery.
     *
     * @return {object} A jQuery promise.
     */
    function loadAssets() {
        if ($.fn.pptxToHtml && $.fn.divs2slides && window.FileReaderJS &&
                window.JSZip && window.JSZipUtils && window.d3 && window.nv) {
            return $.Deferred().resolve().promise();
        }

        if (!assetspromise) {
            assetspromise = loadGlobalScript('jszip.min.js')
                .then(function() {
                    return loadGlobalScript('jszip-utils.min.js');
                })
                .then(function() {
                    return loadGlobalScript('filereader.js');
                })
                .then(function() {
                    return loadGlobalScript('d3.min.js');
                })
                .then(function() {
                    return loadGlobalScript('nv.d3.min.js');
                })
                .then(function() {
                    return loadGlobalScript('dingbat.js');
                })
                .then(function() {
                    return loadGlobalScript('pptxjs.min.js');
                })
                .then(function() {
                    return loadGlobalScript('divs2slides.min.js');
                })
                .then(function() {
                    if (!$.fn.pptxToHtml || !$.fn.divs2slides || !window.FileReaderJS ||
                            !window.JSZip || !window.JSZipUtils || !window.d3 || !window.nv) {
                        return $.Deferred().reject(
                            new Error('One or more PPTX.js dependencies did not initialize.')
                        );
                    }
                })
                .fail(function(jqxhr, status, error) {
                    assetspromise = null;
                    window.console.error(
                        'PPT Previewer failed to load its required viewer assets.',
                        error || status
                    );
                });
        }

        return assetspromise;
    }

    /**
     * Send a keyboard event to PPTX.js, which owns slide selection.
     *
     * @param {string} key Keyboard key.
     * @param {number} keyCode Legacy key code.
     */
    function sendKey(key, keyCode) {
        $(document).trigger($.Event('keydown', {
            key: key,
            keyCode: keyCode,
            which: keyCode
        }));
    }

    /**
     * Update the visible slide counter when PPTX.js exposes slide numbers.
     *
     * @param {jQuery} $container Presentation container.
     */
    function updateCounter($container) {
        var $counter = $('#slide-counter');
        var current = parseInt($container.find('#slides-slide-num').first().text(), 10);
        var total = parseInt($container.find('#slides-total-slides-num').first().text(), 10);
        var template = $counter.attr('data-template');

        if (!current || !total || !template) {
            return;
        }

        $counter.text(template
            .replace('{$a->current}', current)
            .replace('{$a->total}', total));
    }

    /**
     * Create miniature, accessible slide selectors from rendered slides.
     *
     * @param {jQuery} $container Presentation container.
     * @param {jQuery} $thumbnails Thumbnail panel.
     */
    function buildThumbnails($container, $thumbnails) {
        var $slides = $container.find('.slide');
        var count = $slides.length;

        if (!count || $thumbnails.data('slideCount') === count) {
            return;
        }

        var labeltemplate = $thumbnails.attr('data-template');
        if (!labeltemplate) {
            return;
        }

        $thumbnails.empty().data('slideCount', count);
        $slides.each(function(index) {
            var $slide = $(this);
            var $preview = $slide.clone(false, false);
            var width = $slide.outerWidth() || 720;
            var height = $slide.outerHeight() || 405;
            var scale = Math.min(120 / width, 68 / height);
            var label = labeltemplate.replace('{$a}', index + 1);
            var $button = $('<button>', {
                type: 'button',
                class: 'pptpreviewer-thumbnail',
                'data-slide-index': index + 1,
                'aria-label': label
            });

            $preview.removeAttr('id').addClass('pptpreviewer-thumbnail-preview');
            $preview.find('[id]').removeAttr('id');
            $preview.find('video, audio, iframe').remove();
            $preview.css({
                width: width,
                height: height,
                transform: 'scale(' + scale + ')',
                transformOrigin: 'top left'
            });
            $preview[0].style.setProperty('display', 'block', 'important');
            $button.append($preview);
            $thumbnails.append($button);
        });
    }

    /**
     * Initialize a PPTX presentation viewer.
     *
     * @param {string} ppturl URL of the presentation.
     */
    function init(ppturl) {
        var $root = $('#pptpreviewer');
        var $container = $('#pptx-container');
        var $thumbnails = $('#slide-thumbnails');

        if (!$root.length || !$container.length || $root.data('pptpreviewerInitialized')) {
            return;
        }

        $root.data('pptpreviewerInitialized', true);

        function showLoadError() {
            $container.text($container.attr('data-load-error'));
        }

        function refreshViewer() {
            updateCounter($container);
            var $slides = $container.find('.slide');
            if ($slides.length) {
                $container.find('#pptx-loading-placeholder').remove();

                var current = parseInt($container.find('#slides-slide-num').first().text(), 10);
                if (!current || current > $slides.length) {
                    current = 1;
                }

                $slides.each(function(index) {
                    var display = index + 1 === current ? 'block' : 'none';
                    if (this.style.getPropertyValue('display') !== display ||
                            this.style.getPropertyPriority('display') !== 'important') {
                        this.style.setProperty('display', display, 'important');
                    }
                });
            } else if (!$container.find('.slides-loadnig-msg').length) {
                showLoadError();
            }
            buildThumbnails($container, $thumbnails);
        }

        loadAssets().done(function() {
            try {
                if (!document.getElementById('mod-pptpreviewer-pptxjs-css')) {
                    $('<link>', {
                        id: 'mod-pptpreviewer-pptxjs-css',
                        rel: 'stylesheet',
                        href: vendorpath + 'pptxjs.css'
                    }).appendTo('head');
                }
                if (!document.getElementById('mod-pptpreviewer-nvd3-css')) {
                    $('<link>', {
                        id: 'mod-pptpreviewer-nvd3-css',
                        rel: 'stylesheet',
                        href: vendorpath + 'nv.d3.min.css'
                    }).appendTo('head');
                }

                $container.pptxToHtml({
                    pptxFileUrl: ppturl,
                    slideMode: true,
                    slidesScale: '100%',
                    keyBoardShortCut: true,
                    slideModeConfig: {
                        first: 1,
                        nav: true,
                        keyBoardShortCut: true,
                        showSlideNum: true,
                        showTotalSlideNum: true,
                        autoSlide: false
                    }
                });
            } catch (error) {
                $root.data('pptpreviewerInitialized', false);
                window.console.error(error);
                showLoadError();
                return;
            }

            var observer = new MutationObserver(refreshViewer);
            observer.observe($container[0], {
                childList: true,
                subtree: true,
                attributes: true
            });
            refreshViewer();
        }).fail(showLoadError);

        $('#prev-btn').on('click', function() {
            var $control = $container.find('#slides-prev');
            if ($control.length) {
                $control.trigger('click');
            } else {
                sendKey('ArrowLeft', 37);
            }
        });

        $('#next-btn').on('click', function() {
            var $control = $container.find('#slides-next');
            if ($control.length) {
                $control.trigger('click');
            } else {
                sendKey('ArrowRight', 39);
            }
        });

        $('#fullscreen-btn').on('click', function() {
            var element = $root[0];
            var requestFullscreen = element.requestFullscreen ||
                element.webkitRequestFullscreen ||
                element.mozRequestFullScreen ||
                element.msRequestFullscreen;

            if (requestFullscreen) {
                requestFullscreen.call(element);
            }
        });

        $root.on('click', '#slide-thumbnails [data-slide-index]', function() {
            var target = parseInt($(this).attr('data-slide-index'), 10);
            var current = parseInt($container.find('#slides-slide-num').first().text(), 10) || 1;
            var nextControl = $container.find('#slides-next');
            var previousControl = $container.find('#slides-prev');
            var steps = Math.abs(target - current);
            var control = target > current ? nextControl : previousControl;

            for (var index = 0; index < steps && control.length; index++) {
                control.trigger('click');
            }
        });

        $(document).on('keydown.pptpreviewer', function(event) {
            if (event.altKey || event.ctrlKey || event.metaKey ||
                    $(event.target).is('input, textarea, select, [contenteditable="true"]')) {
                return;
            }

            if (event.key === 'ArrowLeft' || event.which === 37 ||
                    event.key === 'ArrowRight' || event.which === 39) {
                window.setTimeout(refreshViewer, 0);
            }
        });
    }

    return {
        init: init
    };
});
