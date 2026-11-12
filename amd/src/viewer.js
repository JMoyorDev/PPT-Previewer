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
     * Update the visible slide counter.
     *
     * @param {jQuery} $container Presentation container.
     * @param {number} current Current slide number.
     */
    function updateCounter($container, current) {
        var $counter = $('#slide-counter');
        var total = $container.find('.slide').length;
        var template = $counter.attr('data-template');

        if (!total || !template) {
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
        var currentSlide = 1;

        if (!$root.length || !$container.length || $root.data('pptpreviewerInitialized')) {
            return;
        }

        $root.data('pptpreviewerInitialized', true);

        function showLoadError() {
            $container.text($container.attr('data-load-error'));
        }

        function refreshViewer() {
            var $slides = $container.find('.slide');
            if ($slides.length) {
                $container.find('#pptx-loading-placeholder').remove();

                if (currentSlide > $slides.length) {
                    currentSlide = $slides.length;
                }

                $slides.each(function(index) {
                    var display = index + 1 === currentSlide ? 'block' : 'none';
                    if (this.style.getPropertyValue('display') !== display ||
                            this.style.getPropertyPriority('display') !== 'important') {
                        this.style.setProperty('display', display, 'important');
                    }
                });
                fitSlide($slides.eq(currentSlide - 1));
                updateCounter($container, currentSlide);
            } else if (!$container.find('.slides-loadnig-msg').length) {
                showLoadError();
            }
            buildThumbnails($container, $thumbnails);
        }

        function fitSlide($slide) {
            var slide = $slide[0];
            var slideWidth = slide.offsetWidth;
            var slideHeight = slide.offsetHeight;
            var container = $container[0];

            if (!slideWidth || !slideHeight || !container.clientWidth || !container.clientHeight) {
                return;
            }

            var scale = Math.min(
                container.clientWidth / slideWidth,
                container.clientHeight / slideHeight,
                1
            );
            var transform = 'scale(' + scale + ')';

            if (slide.style.transformOrigin !== 'center center') {
                slide.style.transformOrigin = 'center center';
            }
            if (slide.style.transform !== transform) {
                slide.style.transform = transform;
            }
        }

        function goToSlide(target) {
            var total = $container.find('.slide').length;
            if (!total || !isFinite(target) || target < 1 || target > total) {
                return;
            }

            currentSlide = target;
            refreshViewer();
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
                    slideMode: false,
                    slidesScale: '100%',
                    keyBoardShortCut: false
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
            goToSlide(currentSlide - 1);
        });

        $('#next-btn').on('click', function() {
            goToSlide(currentSlide + 1);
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
            goToSlide(target);
        });

        $(document).on('keydown.pptpreviewer', function(event) {
            if (event.altKey || event.ctrlKey || event.metaKey ||
                    $(event.target).is('input, textarea, select, [contenteditable="true"]')) {
                return;
            }

            if (event.key === 'ArrowLeft' || event.which === 37) {
                goToSlide(currentSlide - 1);
            } else if (event.key === 'ArrowRight' || event.which === 39) {
                goToSlide(currentSlide + 1);
            }
        });

        $(window).on('resize.pptpreviewer', refreshViewer);
        $(document).on('fullscreenchange.pptpreviewer', refreshViewer);
    }

    return {
        init: init
    };
});
