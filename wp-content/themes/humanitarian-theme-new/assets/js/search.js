/**
 * Live Search with AJAX and Category Filtering
 *
 * Shows results instantly in the overlay as the user types.
 * Supports category-only browsing (empty query + category selected).
 *
 * @package HumanitarianBlog
 * @since 1.1.0
 */

(function() {
    'use strict';

    let searchTimeout;
    const DEBOUNCE_DELAY = 250;

    document.addEventListener('DOMContentLoaded', function() {
        initLiveSearch();
        initSearchHistory();
    });

    /**
     * Initialize live search
     */
    function initLiveSearch() {
        var searchInputs = document.querySelectorAll('.search-field');

        searchInputs.forEach(function(input) {
            // Live search on every keystroke
            input.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                var query = this.value.trim();
                var categoryId = getCategoryValue(this);

                // If query is empty and no category, hide results
                if (query.length === 0 && !categoryId) {
                    hideSearchResults();
                    return;
                }

                // Trigger search after debounce
                var self = this;
                searchTimeout = setTimeout(function() {
                    performSearch(query, self);
                }, DEBOUNCE_DELAY);
            });

            // Enter key: perform AJAX search in overlay (don't submit form)
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    e.stopPropagation();

                    var query = this.value.trim();
                    var categoryId = getCategoryValue(this);

                    if (query.length > 0 || categoryId) {
                        clearTimeout(searchTimeout);
                        performSearch(query, this);
                    }
                } else {
                    handleSearchKeyboard.call(this, e);
                }
            });
        });

        // Prevent form submission - always use live search
        var searchForms = document.querySelectorAll('.search-form');
        searchForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var input = form.querySelector('.search-field');
                if (input) {
                    var query = input.value.trim();
                    var categoryId = getCategoryValue(input);
                    if (query.length > 0 || categoryId) {
                        clearTimeout(searchTimeout);
                        performSearch(query, input);
                    }
                }
            });
        });

        // Category filter change triggers search
        var categoryFilters = document.querySelectorAll('.search-filter-category');
        categoryFilters.forEach(function(select) {
            select.addEventListener('change', function() {
                var form = this.closest('.search-form');
                if (!form) return;
                var input = form.querySelector('.search-field');
                if (!input) return;
                var query = input.value.trim();
                var categoryId = this.value;

                // Always search when category changes (even with empty query)
                clearTimeout(searchTimeout);
                if (query.length > 0 || categoryId) {
                    performSearch(query, input);
                } else {
                    hideSearchResults();
                }
            });
        });
    }

    /**
     * Get category select value from the same form
     */
    function getCategoryValue(inputElement) {
        var form = inputElement.closest('.search-form');
        var categorySelect = form ? form.querySelector('.search-filter-category') : null;
        return categorySelect ? categorySelect.value : '';
    }

    /**
     * Perform AJAX search
     */
    function performSearch(query, inputElement) {
        var resultsContainer = getOrCreateResultsContainer(inputElement);
        var categoryId = getCategoryValue(inputElement);

        // Nothing to search for
        if (!query && !categoryId) {
            hideSearchResults();
            return;
        }

        resultsContainer.innerHTML = '<div class="search-loading">Searching...</div>';
        resultsContainer.classList.add('is-visible');

        var formData = new URLSearchParams();
        formData.append('action', 'live_search');
        formData.append('nonce', humanitarianBlogAjax.search_nonce);
        formData.append('query', query);

        if (categoryId) {
            formData.append('category', categoryId);
        }

        fetch(humanitarianBlogAjax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                displaySearchResults(data.data, resultsContainer, query, categoryId);
                if (query) {
                    saveToSearchHistory(query);
                }
            } else {
                resultsContainer.innerHTML = '<div class="search-error">' + escapeHtml(data.data || 'Search failed.') + '</div>';
            }
        })
        .catch(function(error) {
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<div class="search-error">An error occurred.</div>';
        });
    }

    /**
     * Display search results
     */
    function displaySearchResults(results, container, query, categoryId) {
        if (!results || results.length === 0) {
            var msg = query
                ? 'No results found for "' + escapeHtml(query) + '"'
                : 'No articles found in this category.';
            container.innerHTML = '<div class="search-no-results">' + msg + '</div>';
            return;
        }

        // Results header
        var headerText = '';
        if (!query && categoryId) {
            headerText = '<div class="search-results-header">' + results.length + ' articles</div>';
        } else if (query) {
            headerText = '<div class="search-results-header">' + results.length + ' results for "' + escapeHtml(query) + '"</div>';
        }

        var html = headerText + '<ul class="live-search-results">';

        results.forEach(function(result) {
            html += '<li class="search-result-item">';
            html += '<a href="' + result.url + '">';
            if (result.thumbnail) {
                html += '<img src="' + result.thumbnail + '" alt="" loading="lazy">';
            }
            html += '<div class="result-content">';
            html += '<span class="result-category">' + escapeHtml(result.category) + '</span>';
            html += '<h4>' + (query ? highlightTerm(result.title, query) : escapeHtml(result.title)) + '</h4>';
            html += '<p>' + (query ? highlightTerm(result.excerpt, query) : escapeHtml(result.excerpt)) + '</p>';
            html += '</div>';
            html += '</a>';
            html += '</li>';
        });

        html += '</ul>';
        container.innerHTML = html;
    }

    /**
     * Highlight search term in text (XSS-safe)
     */
    function highlightTerm(text, term) {
        if (!term) return escapeHtml(text);
        var escapedText = escapeHtml(text);
        var escapedTerm = escapeHtml(term);
        var regex = new RegExp('(' + escapeRegex(escapedTerm) + ')', 'gi');
        return escapedText.replace(regex, '<mark>$1</mark>');
    }

    /**
     * Escape HTML (XSS prevention)
     */
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Escape regex special characters
     */
    function escapeRegex(text) {
        return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    /**
     * Get or create results container
     */
    function getOrCreateResultsContainer(inputElement) {
        var wrapper = inputElement.closest('.search-form__wrapper');
        var container = wrapper ? wrapper.querySelector('.live-search-container') : null;

        if (!container) {
            container = inputElement.parentElement.querySelector('.live-search-container');
        }

        if (!container) {
            container = document.createElement('div');
            container.className = 'live-search-container';
            (wrapper || inputElement.parentElement).appendChild(container);
        }

        return container;
    }

    /**
     * Hide search results
     */
    function hideSearchResults() {
        var containers = document.querySelectorAll('.live-search-container');
        containers.forEach(function(container) {
            container.classList.remove('is-visible');
        });
    }

    /**
     * Handle keyboard navigation in search results
     */
    function handleSearchKeyboard(e) {
        var wrapper = this.closest('.search-form__wrapper');
        var resultsContainer = wrapper ? wrapper.querySelector('.live-search-container') : null;
        if (!resultsContainer || !resultsContainer.classList.contains('is-visible')) return;

        var results = resultsContainer.querySelectorAll('.search-result-item a');
        if (results.length === 0) return;

        var currentIndex = -1;
        results.forEach(function(result, index) {
            if (result === document.activeElement) {
                currentIndex = index;
            }
        });

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentIndex < results.length - 1) {
                results[currentIndex + 1].focus();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentIndex > 0) {
                results[currentIndex - 1].focus();
            } else {
                this.focus();
            }
        } else if (e.key === 'Escape') {
            hideSearchResults();
            this.blur();
        }
    }

    /**
     * Search history with localStorage
     */
    function initSearchHistory() {
        var HISTORY_KEY = 'humanitarian_search_history';
        var MAX_HISTORY = 5;

        window.saveToSearchHistory = function(query) {
            if (!window.localStorage) return;

            var history = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
            history = history.filter(function(item) { return item !== query; });
            history.unshift(query);
            history = history.slice(0, MAX_HISTORY);
            localStorage.setItem(HISTORY_KEY, JSON.stringify(history));
        };

        window.getSearchHistory = function() {
            if (!window.localStorage) return [];
            return JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
        };
    }

    // Close results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-form') && !e.target.closest('.live-search-container')) {
            hideSearchResults();
        }
    });

})();
