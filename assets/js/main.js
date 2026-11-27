(function () {
    "use strict";

    // 1. Menu mobile responsivo
    var navToggle = document.getElementById("nav-toggle");
    var mainNav = document.getElementById("main-nav");

    if (navToggle && mainNav) {
        var setNavState = function (isOpen) {
            mainNav.classList.toggle("is-open", isOpen);
            navToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
            navToggle.setAttribute(
                "aria-label",
                isOpen ? "Fechar menu de navegação" : "Abrir menu de navegação"
            );
        };

        navToggle.addEventListener("click", function () {
            var isOpen = mainNav.classList.contains("is-open");
            setNavState(!isOpen);
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && mainNav.classList.contains("is-open")) {
                setNavState(false);
                navToggle.focus();
            }
        });

        document.addEventListener("click", function (event) {
            if (
                mainNav.classList.contains("is-open") &&
                !mainNav.contains(event.target) &&
                !navToggle.contains(event.target)
            ) {
                setNavState(false);
            }
        });
    }

    // 2. Controles do Player Ao Vivo na Página Inicial
    var toggleTheaterBtn = document.getElementById("toggle-theater");
    var liveStage = document.getElementById("live-stage");
    var reloadPlayerBtn = document.getElementById("reload-player");
    var liveIframe = document.getElementById("tv-live-iframe");

    if (toggleTheaterBtn && liveStage) {
        toggleTheaterBtn.addEventListener("click", function () {
            var isTheater = liveStage.classList.toggle("is-theater");
            toggleTheaterBtn.setAttribute("aria-pressed", isTheater ? "true" : "false");
            toggleTheaterBtn.textContent = isTheater ? "Modo Padrão" : "Modo Teatro";
        });
    }

    if (reloadPlayerBtn && liveIframe) {
        reloadPlayerBtn.addEventListener("click", function () {
            var currentSrc = liveIframe.getAttribute("src");
            if (currentSrc) {
                liveIframe.setAttribute("src", currentSrc);
            }
        });
    }

    // 3. Abas e busca instantânea na página de Programação
    var dayTabs = document.querySelectorAll("[data-day-tab]");
    var dayPanels = document.querySelectorAll("[data-day-panel]");
    var scheduleSearch = document.getElementById("schedule-search");
    var scheduleEmpty = document.getElementById("schedule-empty");

    var applyScheduleFilter = function () {
        var activePanel = document.querySelector(".schedule-panel.is-active");
        if (!activePanel) {
            return;
        }
        var term = scheduleSearch ? scheduleSearch.value.trim().toLowerCase() : "";
        var items = activePanel.querySelectorAll("[data-schedule-item]");
        var visibleCount = 0;

        items.forEach(function (item) {
            var haystack = (item.getAttribute("data-search") || "").toLowerCase();
            var matches = term === "" || haystack.indexOf(term) !== -1;
            item.classList.toggle("is-hidden", !matches);
            if (matches) {
                visibleCount += 1;
            }
        });

        if (scheduleEmpty) {
            scheduleEmpty.classList.toggle("is-hidden", visibleCount > 0);
        }
    };

    if (dayTabs.length > 0 && dayPanels.length > 0) {
        dayTabs.forEach(function (tab) {
            tab.addEventListener("click", function (event) {
                event.preventDefault();
                var targetDay = tab.getAttribute("data-day-tab");

                dayTabs.forEach(function (t) {
                    var active = t.getAttribute("data-day-tab") === targetDay;
                    t.classList.toggle("is-active", active);
                    t.setAttribute("aria-selected", active ? "true" : "false");
                });

                dayPanels.forEach(function (panel) {
                    var active = panel.getAttribute("data-day-panel") === targetDay;
                    panel.classList.toggle("is-active", active);
                });

                if (window.history && window.history.replaceState && targetDay) {
                    window.history.replaceState(null, "", "programacao.php?dia=" + encodeURIComponent(targetDay));
                }

                applyScheduleFilter();
            });
        });
    }

    if (scheduleSearch) {
        scheduleSearch.addEventListener("input", applyScheduleFilter);
    }

    // 4. Filtro instantâneo nos catálogos (Programas e Notícias)
    var filterForms = document.querySelectorAll("[data-live-filter-form]");
    filterForms.forEach(function (form) {
        var scope = form.getAttribute("data-live-filter-form");
        var searchInput = form.querySelector('[data-filter-input="' + scope + '"]');
        var catLinks = form.querySelectorAll("[data-filter-cat]");
        var items = document.querySelectorAll('[data-filter-item="' + scope + '"]');
        var emptyState = document.getElementById(scope + "-empty");

        var currentCategory = "";
        catLinks.forEach(function (link) {
            if (link.classList.contains("is-active")) {
                currentCategory = link.getAttribute("data-filter-cat") || "";
            }
        });

        var runFilter = function () {
            var term = searchInput ? searchInput.value.trim().toLowerCase() : "";
            var count = 0;

            items.forEach(function (card) {
                var cardCat = card.getAttribute("data-category") || "";
                var cardSearch = (card.getAttribute("data-search") || "").toLowerCase();
                var matchCat = currentCategory === "" || cardCat === currentCategory;
                var matchTerm = term === "" || cardSearch.indexOf(term) !== -1;
                var visible = matchCat && matchTerm;
                card.classList.toggle("is-hidden", !visible);
                if (visible) {
                    count += 1;
                }
            });

            if (emptyState) {
                emptyState.classList.toggle("is-hidden", count > 0);
            }
        };

        if (searchInput) {
            searchInput.addEventListener("input", runFilter);
        }

        // Mantém navegação progressiva apenas quando não há categoria pré-filtrada pelo servidor,
        // ou filtra localmente quando todos os cards já estão no DOM.
        var allRendered = items.length > 0 && currentCategory === "" && (!searchInput || searchInput.value === "");
        if (allRendered) {
            catLinks.forEach(function (link) {
                link.addEventListener("click", function (event) {
                    event.preventDefault();
                    currentCategory = link.getAttribute("data-filter-cat") || "";
                    catLinks.forEach(function (l) {
                        l.classList.toggle("is-active", l === link);
                    });
                    runFilter();
                });
            });
        }
    });
})();
