const assert = require('node:assert/strict');
const { test } = require('node:test');
const activateDashboardTab = require('../../public/js/candidate-dashboard-tabs.js');

class Tab {
    constructor(dataKey, key) {
        this.dataset = { [dataKey]: key };
        this.attributes = {};
        this.classNames = new Set();
        this.classList = {
            toggle: (name, enabled) => {
                if (enabled) {
                    this.classNames.add(name);
                } else {
                    this.classNames.delete(name);
                }
            },
        };
    }

    setAttribute(name, value) {
        this.attributes[name] = value;
    }
}

class Panel {
    constructor(dataKey, key) {
        this.dataset = { [dataKey]: key };
        this.hidden = false;
        this.focusCount = 0;
    }

    focus(options) {
        this.focusCount++;
        this.focusOptions = options;
    }
}

test('activates candidate tabs and focuses the revealed upload panel', () => {
    const tabs = [new Tab('candidateTab', 'drh'), new Tab('candidateTab', 'upload')];
    const panels = [
        new Panel('candidatePanel', 'drh'),
        new Panel('candidatePanel', 'upload'),
        new Panel('candidatePanel', 'upload'),
    ];
    let hash = '';

    activateDashboardTab(tabs, panels, 'upload', {
        tabDataKey: 'candidateTab',
        panelDataKey: 'candidatePanel',
        history: { replaceState: (_state, _title, nextHash) => { hash = nextHash; } },
        focusPanel: true,
    });

    assert.equal(tabs[0].attributes['aria-selected'], 'false');
    assert.equal(tabs[0].tabIndex, -1);
    assert.equal(tabs[1].attributes['aria-selected'], 'true');
    assert.equal(tabs[1].tabIndex, 0);
    assert.deepEqual([...tabs[1].classNames], ['active']);
    assert.equal(panels[0].hidden, true);
    assert.equal(panels[1].hidden, false);
    assert.equal(panels[2].hidden, false);
    assert.equal(panels[1].focusCount, 1);
    assert.equal(panels[2].focusCount, 0);
    assert.deepEqual(panels[1].focusOptions, { preventScroll: true });
    assert.equal(hash, '#upload');
});

test('activates a DRH tab without moving focus during initial page setup', () => {
    const tabs = [new Tab('drhTab', 'personal'), new Tab('drhTab', 'family')];
    const panels = [new Panel('drhPanel', 'personal'), new Panel('drhPanel', 'family')];
    let hash = '';

    activateDashboardTab(tabs, panels, 'personal', {
        tabDataKey: 'drhTab',
        panelDataKey: 'drhPanel',
        hashPrefix: 'drh-',
        updateHash: false,
        focusPanel: false,
        history: { replaceState: (_state, _title, nextHash) => { hash = nextHash; } },
    });

    assert.equal(tabs[0].attributes['aria-selected'], 'true');
    assert.equal(tabs[0].tabIndex, 0);
    assert.equal(tabs[1].attributes['aria-selected'], 'false');
    assert.equal(tabs[1].tabIndex, -1);
    assert.equal(panels[0].hidden, false);
    assert.equal(panels[1].hidden, true);
    assert.equal(panels[0].focusCount, 0);
    assert.equal(hash, '');
});
