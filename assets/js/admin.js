jQuery(function ($) {
  'use strict';
  $(document).on('click', '.ba-upload', function (event) {
    event.preventDefault();
    const button = $(this);
    const input = button.siblings('input');
    const frame = wp.media({
      title: 'Select academy media',
      button: { text: 'Use this media' },
      library: { type: 'image' },
      multiple: false
    });
    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      input.val(attachment.url).trigger('change');
    });
    frame.open();
  });
});
