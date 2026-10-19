(function (root, factory) {
    const activateDashboardTab = factory();

    if (typeof module === 'object' && module.exports) {
        module.exports = activateDashboardTab;
    } else {
        root.activateDashboardTab = activateDashboardTab;
    }
})(globalThis, function () {
    return function activateDashboardTab(
        tabs,
        panels,
        tabKey,
        {
            tabDataKey,
            panelDataKey,
            hashPrefix = '',
            updateHash = true,
            focusPanel = false,
            history = globalThis.history,
        }
    ) {
        tabs.forEach((tab) => {
            const active = tab.dataset[tabDataKey] === tabKey;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
        });
        panels.forEach((panel) => {
            panel.hidden = panel.dataset[panelDataKey] !== tabKey;
        });
        if (focusPanel) {
            panels.find((panel) => !panel.hidden)?.focus({ preventScroll: true });
        }
        if (updateHash) {
            history.replaceState(null, '', '#' + hashPrefix + tabKey);
        }
    };
});
