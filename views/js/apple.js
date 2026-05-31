(function () {
  'use strict';

  var placeholders = document.querySelectorAll('[data-sociallogin-placeholder="1"]');

  for (var i = 0; i < placeholders.length; i += 1) {
    placeholders[i].setAttribute('data-sociallogin-ready', '0');
  }
}());
