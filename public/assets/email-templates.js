'use strict';
if (window.tinymce) {
  tinymce.init({
    selector: '.email-rich-text', license_key: 'gpl', promotion: false,
    menubar: false, plugins: 'lists link',
    toolbar: 'undo redo | bold italic underline | bullist numlist | link removeformat',
    height: 260, branding: true, browser_spellcheck: true,
    valid_elements: 'p,br,strong,b,em,i,u,ul,ol,li,h2,h3,blockquote,a[href]',
    paste_data_images: false, convert_urls: false
  });
}
