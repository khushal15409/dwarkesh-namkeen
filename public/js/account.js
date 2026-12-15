/* Account tabs: keep the open tab in the address (?tab=) so reloads and shared links land on it. */
(function () {
  'use strict';
  document.querySelectorAll('#dnAccount [data-tab]').forEach(function (tab) {
    tab.addEventListener('shown.bs.tab', function () {
      var url = new URL(window.location.href);
      url.searchParams.set('tab', tab.dataset.tab);
      window.history.replaceState(null, '', url);
    });
  });
})();
