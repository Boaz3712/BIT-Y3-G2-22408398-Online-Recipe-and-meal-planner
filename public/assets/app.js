/* ============================================================
   Vanilla JavaScript only — live search (Fetch API + JSON),
   delete confirmation, shopping-list ticking and printing.
   ============================================================ */

const BASE = window.APP_BASE || '';

/* ---------- 1. Live recipe search through the JSON API ---------- */
const liveSearch = document.getElementById('live-search');
const searchResults = document.getElementById('search-results');
const tableWrap = document.getElementById('recipe-table-wrap');

if (liveSearch && searchResults && tableWrap) {
  let timer = null;

  function showResults(items, query) {
    searchResults.innerHTML = ''; // build with DOM nodes, never innerHTML from input

    if (items.length === 0) {
      const p = document.createElement('p');
      p.className = 'muted';
      p.textContent = 'No recipes match "' + query + '".';
      searchResults.appendChild(p);
      return;
    }

    const ul = document.createElement('ul');
    ul.className = 'list';

    items.forEach(recipe => {
      const li = document.createElement('li');
      const link = document.createElement('a');
      link.href = BASE + '/recipes/' + recipe.recipe_id;
      link.textContent = recipe.title;

      const badge = document.createElement('span');
      badge.className = 'badge ' + String(recipe.category || 'other').toLowerCase();
      badge.textContent = recipe.category;

      li.appendChild(link);
      li.appendChild(badge);
      ul.appendChild(li);
    });

    searchResults.appendChild(ul);
  }

  function showError() {
    searchResults.innerHTML = '';
    const p = document.createElement('p');
    p.className = 'flash error';
    p.textContent = 'Search is temporarily unavailable. Please try again.';
    searchResults.appendChild(p);
  }

  liveSearch.addEventListener('input', () => {
    const q = liveSearch.value.trim();
    clearTimeout(timer);

    if (q === '') {
      searchResults.innerHTML = '';
      searchResults.classList.add('hidden');
      tableWrap.classList.remove('hidden');
      return;
    }

    timer = setTimeout(() => {
      fetch(BASE + '/api/recipes/search?q=' + encodeURIComponent(q), {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      })
        .then(response => {
          if (!response.ok) throw new Error('Bad response');
          return response.json();
        })
        .then(data => {
          if (!data.ok) throw new Error(data.error || 'Search failed');
          showResults(data.results, q);
          tableWrap.classList.add('hidden');
          searchResults.classList.remove('hidden');
        })
        .catch(() => {
          showError();
          tableWrap.classList.add('hidden');
          searchResults.classList.remove('hidden');
        });
    }, 200);
  });
}

/* ---------- 2. Confirm before destructive actions ---------- */
document.querySelectorAll('.delete-form').forEach(form => {
  form.addEventListener('submit', event => {
    const title = form.dataset.title || 'this item';
    if (!confirm('Delete ' + title + '? This cannot be undone.')) {
      event.preventDefault();
    }
  });
});

/* ---------- 3. Tick off shopping-list items ---------- */
document.querySelectorAll('.shopping-check').forEach(box => {
  box.addEventListener('change', () => {
    const row = box.closest('li');
    if (row) row.classList.toggle('done', box.checked);
  });
});

/* ---------- 4. Print the shopping list ---------- */
const printButton = document.getElementById('print-list');
if (printButton) {
  printButton.addEventListener('click', () => window.print());
}
