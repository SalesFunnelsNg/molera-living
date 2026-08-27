document.addEventListener('DOMContentLoaded', function () {
  var normalizePath = function (path) {
    var value = path || '/';
    if (value.length > 1 && !value.endsWith('/')) {
      value += '/';
    }
    return value;
  };

  var currentPath = normalizePath(window.location.pathname);
  var links = document.querySelectorAll('.ml-primary-nav a.wp-block-navigation-item__content');

  links.forEach(function (link) {
    var url;

    try {
      url = new URL(link.href, window.location.origin);
    } catch (error) {
      return;
    }

    var linkPath = normalizePath(url.pathname);
    var isCurrent = linkPath === currentPath;

    if (!isCurrent && linkPath === '/projects/' && currentPath.indexOf('/projects/') === 0) {
      isCurrent = true;
    }

    if (!isCurrent) {
      return;
    }

    link.setAttribute('aria-current', 'page');

    var item = link.closest('.wp-block-navigation-item');
    if (item) {
      item.classList.add('current-menu-item');
    }
  });
});
