(function () {
  'use strict';

  const config = window.novavaultDownloads || {};
  const strings = config.strings || {};

  const grid = document.getElementById('novavault-grid');

  if (!grid) {
    return;
  }

  const filterGroup = document.getElementById('novavault-filters');
  const filterButtons = filterGroup ? Array.from(filterGroup.querySelectorAll('[data-filter]')) : [];
  const searchForms = Array.from(document.querySelectorAll('[data-novavault-search]'));
  const searchInputs = Array.from(document.querySelectorAll('[data-novavault-search-input]'));
  const loadMoreButton = document.getElementById('novavault-load-more');
  const emptyState = document.getElementById('novavault-empty');
  const resultsStatus = document.getElementById('novavault-results-status');
  const toast = document.getElementById('novavault-toast');
  const toastTitle = document.getElementById('novavault-toast-title');
  const toastMessage = document.getElementById('novavault-toast-message');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  let cards = Array.from(grid.querySelectorAll('[data-novavault-card]'));
  let total = parseInt(config.total, 10) || cards.length;
  let version = String(config.version || '');
  let nextOffset = cards.length < total ? cards.length : null;
  const perPage = parseInt(config.perPage, 10) || 60;
  const maxPage = parseInt(config.maxPage, 10) || perPage;
  const titleCache = new WeakMap();
  const initialQuery = new URLSearchParams(window.location.search).get('q') || '';

  let activeFilter = 'all';
  let query = initialQuery.trim().toLowerCase();
  let announceTimer = null;
  let inputTimer = null;
  let toastTimer = null;
  let pendingLoad = null;
  let loadFailed = false;
  let visibleLimit = perPage;

  searchInputs.forEach((input) => {
    input.value = initialQuery;
  });

  function format(template, value) {
    return String(template || '').replace(/%[sd]/, String(value));
  }

  function allLoaded() {
    return nextOffset === null;
  }

  function searchText(card) {
    let text = titleCache.get(card);

    if (text === undefined) {
      const heading = card.querySelector('h2');
      text = (card.dataset.search || '') + ' ' + (heading ? heading.textContent.trim().toLowerCase() : '');
      titleCache.set(card, text);
    }

    return text;
  }

  function isFiltering() {
    return activeFilter !== 'all' || query !== '';
  }

  function announce(count) {
    if (!resultsStatus) {
      return;
    }

    window.clearTimeout(announceTimer);
    announceTimer = window.setTimeout(() => {
      resultsStatus.textContent = format(strings.results, count);
    }, 400);
  }

  function updateLoadMore(matches) {
    if (!loadMoreButton) {
      return;
    }

    const moreMatches = matches > visibleLimit;
    const moreToFetch = !allLoaded() && (!isFiltering() || loadFailed);

    loadMoreButton.hidden = !(moreMatches || moreToFetch);
  }

  function pop(card) {
    card.classList.remove('is-popping');
    void card.offsetWidth;
    card.classList.add('is-popping');
  }

  function applyFilters(shouldAnnounce, animate) {
    const shouldPop = animate && !reducedMotion.matches;
    let matches = 0;
    let visible = 0;

    cards.forEach((card) => {
      const matchCat = activeFilter === 'all' || card.dataset.cat === activeFilter;
      const matchQuery = searchText(card).includes(query);
      const show = matchCat && matchQuery && matches < visibleLimit;

      if (matchCat && matchQuery) {
        matches += 1;
      }

      const wasHidden = card.hidden;

      card.hidden = !show;

      if (show) {
        visible += 1;

        if (shouldPop && (wasHidden || animate === 'all')) {
          pop(card);
        }
      }
    });

    if (emptyState) {
      emptyState.hidden = matches > 0 || (!allLoaded() && pendingLoad !== null);
    }

    updateLoadMore(matches);

    if (shouldAnnounce) {
      announce(visible);
    }
  }

  function appendCards(html) {
    const template = document.createElement('template');

    template.innerHTML = html;
    template.content.querySelectorAll('[data-novavault-card]').forEach((card) => {
      if (!card.id || !document.getElementById(card.id)) {
        card.hidden = true;
        grid.appendChild(card);
      }
    });

    cards = Array.from(grid.querySelectorAll('[data-novavault-card]'));
  }

  function resetList(newVersion, newTotal) {
    cards.forEach((card) => card.remove());
    cards = [];
    version = String(newVersion);
    total = parseInt(newTotal, 10) || 0;
    nextOffset = total > 0 ? 0 : null;
  }

  function fetchNextPage(pageSize) {
    const url = new URL(config.restUrl, window.location.href);

    url.searchParams.set('offset', String(nextOffset));
    url.searchParams.set('per_page', String(pageSize));
    url.searchParams.set('v', version);

    return fetch(url.toString(), { credentials: 'omit', headers: { Accept: 'application/json' } })
      .then((response) => response.json().then((data) => ({ response, data })))
      .then(({ response, data }) => {
        if (response.status === 409 && data && data.data && data.data.version) {
          resetList(data.data.version, data.data.total);
          return 'reset';
        }

        if (!response.ok || !data) {
          throw new Error('HTTP ' + response.status);
        }

        total = parseInt(data.total, 10) || total;
        appendCards(data.html || '');
        nextOffset = data.next === null || data.next === undefined ? null : parseInt(data.next, 10);

        return nextOffset === null ? 'done' : 'more';
      });
  }

  function loadCards(onePage) {
    if (pendingLoad) {
      return pendingLoad;
    }

    if (!config.restUrl || allLoaded()) {
      return Promise.resolve();
    }

    grid.setAttribute('aria-busy', 'true');

    if (loadMoreButton) {
      loadMoreButton.disabled = true;
    }

    let resets = 0;
    let loadAll = !onePage;

    const step = () =>
      fetchNextPage(loadAll ? maxPage : perPage).then((result) => {
        if (result === 'reset') {
          resets += 1;
          loadAll = true;

          if (resets > 1) {
            throw new Error('List keeps changing');
          }
        }

        if (result !== 'done' && loadAll && !allLoaded()) {
          return step();
        }

        return undefined;
      });

    pendingLoad = step()
      .then(() => {
        loadFailed = false;
      })
      .catch(() => {
        loadFailed = true;
      })
      .finally(() => {
        pendingLoad = null;
        grid.removeAttribute('aria-busy');

        if (loadMoreButton) {
          loadMoreButton.disabled = false;
        }
      });

    return pendingLoad;
  }

  function refresh(shouldAnnounce, animate) {
    if (isFiltering() && !allLoaded()) {
      loadCards(false).then(() => applyFilters(shouldAnnounce, animate ? 'new' : false));
    }

    applyFilters(shouldAnnounce, animate);
  }

  function syncUrl() {
    if (!window.history || !window.history.replaceState) {
      return;
    }

    const url = new URL(window.location.href);

    if (query) {
      url.searchParams.set('q', query);
    } else {
      url.searchParams.delete('q');
    }

    window.history.replaceState(null, '', url.toString());
  }

  if (filterGroup) {
    filterGroup.hidden = false;

    filterGroup.addEventListener('click', (event) => {
      const button = event.target.closest('[data-filter]');

      if (!button) {
        return;
      }

      activeFilter = button.dataset.filter;
      visibleLimit = perPage;
      filterButtons.forEach((item) => {
        item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
      });
      refresh(true, 'all');
    });
  }

  searchInputs.forEach((input) => {
    input.addEventListener('input', () => {
      searchInputs.forEach((other) => {
        if (other !== input) {
          other.value = input.value;
        }
      });

      window.clearTimeout(inputTimer);
      inputTimer = window.setTimeout(() => {
        query = input.value.trim().toLowerCase();
        visibleLimit = perPage;
        refresh(true, 'all');
        syncUrl();
      }, 150);
    });
  });

  searchForms.forEach((form) => {
    form.addEventListener('submit', (event) => {
      const input = form.querySelector('[data-novavault-search-input]');

      event.preventDefault();
      window.clearTimeout(inputTimer);
      query = input ? input.value.trim().toLowerCase() : query;
      visibleLimit = perPage;
      refresh(true, 'all');
      syncUrl();
    });
  });

  if (loadMoreButton) {
    loadMoreButton.addEventListener('click', () => {
      visibleLimit += perPage;

      if (!allLoaded() && (cards.length < visibleLimit || loadFailed)) {
        loadCards(isFiltering() ? false : true).then(() => applyFilters(true, 'new'));
        return;
      }

      applyFilters(true, 'new');
    });
  }

  function showToast(title, message) {
    if (!toast) {
      return;
    }

    toastTitle.textContent = title;
    toastMessage.textContent = message;
    toast.classList.remove('translate-y-24', 'opacity-0');

    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      toast.classList.add('translate-y-24', 'opacity-0');
    }, 2800);
  }

  let spotFrame = 0;
  let spotEvent = null;

  grid.addEventListener('pointermove', (event) => {
    spotEvent = event;

    if (spotFrame) {
      return;
    }

    spotFrame = window.requestAnimationFrame(() => {
      spotFrame = 0;

      const card = spotEvent.target.closest('[data-novavault-card]');

      if (!card) {
        return;
      }

      const rect = card.getBoundingClientRect();

      card.style.setProperty('--x', spotEvent.clientX - rect.left + 'px');
      card.style.setProperty('--y', spotEvent.clientY - rect.top + 'px');
    });
  });

  grid.addEventListener('click', (event) => {
    const link = event.target.closest('[data-novavault-download]');

    if (!link) {
      return;
    }

    if (link.getAttribute('aria-disabled') === 'true') {
      event.preventDefault();
      return;
    }

    const label = link.querySelector('[data-novavault-label]');
    const title = link.dataset.title || '';
    const resetDelay = reducedMotion.matches ? 1200 : 1800;

    link.setAttribute('aria-disabled', 'true');
    link.classList.add('is-downloading');

    if (label) {
      label.textContent = strings.starting || '';
    }

    showToast(strings.started || '', format(strings.onItsWay, title));

    window.setTimeout(() => {
      link.classList.remove('is-downloading');
      link.removeAttribute('aria-disabled');

      if (label) {
        label.textContent = strings.download || '';
      }
    }, resetDelay);
  });

  refresh(false);
})();
