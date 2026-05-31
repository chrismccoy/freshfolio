/**
 * Project Details metabox admin script.
 */
(function ($) {
  'use strict';

  const cfg = window.freshfolioMetabox || {};
  const labels = cfg.i18n || {};

  function cloneTemplate(templateId, tokens) {
    const tpl = document.getElementById(templateId);
    if (!tpl || !tpl.content || !tpl.content.firstElementChild) return null;
    let html = tpl.innerHTML;
    Object.keys(tokens).forEach(function (token) {
      html = html.split(token).join(String(tokens[token]));
    });
    return $($.parseHTML(html.trim())).filter(function () {
      return this.nodeType === 1;
    });
  }

  const $picker = $('#freshfolio-shots-pick');
  const $shotsList = $('#freshfolio-shots-list');
  let mediaFrame = null;

  $picker.on('click', function (event) {
    event.preventDefault();

    if (mediaFrame) {
      mediaFrame.open();
      return;
    }

    mediaFrame = wp.media({
      title: labels.chooseImages || 'Choose screenshots',
      button: { text: labels.useImages || 'Use selected' },
      library: { type: 'image' },
      multiple: 'add',
    });

    mediaFrame.on('select', function () {
      const selection = mediaFrame.state().get('selection');
      selection.each(function (attachment) {
        const data = attachment.toJSON();
        const thumb = (data.sizes && data.sizes.thumbnail && data.sizes.thumbnail.url) || data.url;
        if ($shotsList.find('[data-id="' + data.id + '"]').length > 0) return;
        const $item = cloneTemplate('freshfolio-shot-template', {
          __ID__: data.id,
          __SRC__: thumb,
        });
        if ($item) $shotsList.append($item);
      });
    });

    mediaFrame.open();
  });

  $shotsList.on('click', '.freshfolio-shot-remove', function (event) {
    event.preventDefault();
    $(this).closest('.freshfolio-mb-shot').remove();
  });

  const $blocks = $('#freshfolio-blocks');
  const $addBlock = $('#freshfolio-block-add');

  function nextBlockIndex() {
    let max = -1;
    $blocks.find('.freshfolio-mb-block').each(function () {
      const i = parseInt($(this).attr('data-index'), 10);
      if (!isNaN(i) && i > max) max = i;
    });
    return max + 1;
  }

  $addBlock.on('click', function (event) {
    event.preventDefault();
    const $block = cloneTemplate('freshfolio-block-template', { __INDEX__: nextBlockIndex() });
    if ($block) $blocks.append($block);
  });

  $blocks.on('click', '.freshfolio-block-remove', function (event) {
    event.preventDefault();
    $(this).closest('.freshfolio-mb-block').remove();
  });

  $blocks.on('click', '.freshfolio-feat-add', function (event) {
    event.preventDefault();
    const $block = $(this).closest('.freshfolio-mb-block');
    const index = $block.attr('data-index');
    const $row = cloneTemplate('freshfolio-feature-row-template', { __INDEX__: index });
    if ($row) $block.find('.freshfolio-mb-block-features').append($row);
  });

  $blocks.on('click', '.freshfolio-feat-remove', function (event) {
    event.preventDefault();
    $(this).closest('.feat').remove();
  });

  const $stack = $('#freshfolio-tech-stack');
  const $addStackRow = $('#freshfolio-stackrow-add');

  function nextStackIndex() {
    let max = -1;
    $stack.find('.freshfolio-mb-stackrow').each(function () {
      const i = parseInt($(this).attr('data-index'), 10);
      if (!isNaN(i) && i > max) max = i;
    });
    return max + 1;
  }

  $addStackRow.on('click', function (event) {
    event.preventDefault();
    const $row = cloneTemplate('freshfolio-stackrow-template', { __INDEX__: nextStackIndex() });
    if ($row) $stack.append($row);
  });

  $stack.on('click', '.freshfolio-stackrow-remove', function (event) {
    event.preventDefault();
    $(this).closest('.freshfolio-mb-stackrow').remove();
  });

  const $keyfeatures = $('#freshfolio-keyfeatures');
  const $addKeyFeature = $('#freshfolio-keyfeature-add');

  function nextKeyFeatureIndex() {
    let max = -1;
    $keyfeatures.find('.freshfolio-mb-keyfeature').each(function () {
      const i = parseInt($(this).attr('data-index'), 10);
      if (!isNaN(i) && i > max) max = i;
    });
    return max + 1;
  }

  $addKeyFeature.on('click', function (event) {
    event.preventDefault();
    const $card = cloneTemplate('freshfolio-keyfeature-template', { __INDEX__: nextKeyFeatureIndex() });
    if ($card) $keyfeatures.append($card);
  });

  $keyfeatures.on('click', '.freshfolio-keyfeature-remove', function (event) {
    event.preventDefault();
    $(this).closest('.freshfolio-mb-keyfeature').remove();
  });
})(jQuery);
