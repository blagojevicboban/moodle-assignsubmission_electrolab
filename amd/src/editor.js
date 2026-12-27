// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * ElectroLab assignment submission editor and runnable read-only viewer.
 *
 * @module     assignsubmission_electrolab/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const EMPTY_CIRCUIT = {schema: 'electrolab-v1', nodes: [], wires: []};

/**
 * Parse an electrolab-v1 JSON string or return null.
 *
 * @param {string} raw
 * @returns {Object|null}
 */
const parseCircuit = (raw) => {
    if (!raw) {
        return null;
    }
    try {
        const obj = JSON.parse(raw);
        return obj && obj.schema === 'electrolab-v1' ? obj : null;
    } catch (e) {
        return null;
    }
};

/**
 * Mount the interactive ElectroLab workspace inside the submission form. The custom starter circuit of the teacher is in
 * the data-circuit attribute of the host element.
 *
 * @param {string} hostId
 * @param {string} fieldName
 * @param {string} presetId
 * @param {boolean} showAnalyzer
 * @param {boolean} showPresets
 */
export const initEditor = async(
    hostId,
    fieldName,
    presetId = '',
    showAnalyzer = true,
    showPresets = false
) => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const [{Workspace}, {load: loadStrings}] = await Promise.all([
        import('filter_electrolab/ui/workspace-lazy'),
        import('filter_electrolab/ui/langload-lazy'),
    ]);
    await loadStrings();
    const saved = parseCircuit(input.value);
    const starter = parseCircuit(host.dataset.circuit);
    const opts = {
        editable: true,
        analyzer: Boolean(showAnalyzer),
        showPresets: Boolean(showPresets),
        onChange: (circuit) => {
            input.value = JSON.stringify(circuit);
        },
    };
    if (saved) {
        opts.circuit = saved;
    } else if (starter) {
        opts.circuit = starter;
    } else if (presetId) {
        opts.preset = presetId;
    } else {
        opts.circuit = EMPTY_CIRCUIT;
    }
    const ws = new Workspace(host, opts);
    await ws.ready;
    if (!input.value && typeof ws.getCircuit === 'function') {
        input.value = JSON.stringify(ws.getCircuit());
    }
};

/**
 * Mount the runnable read-only ElectroLab viewer for grading and review; the circuit is in the data-circuit attribute.
 *
 * @param {string} hostId
 */
export const initViewer = async(hostId) => {
    const host = document.getElementById(hostId);
    const circuit = parseCircuit(host?.dataset.circuit);
    if (!circuit) {
        return;
    }
    const [{Workspace}, {load: loadStrings}] = await Promise.all([
        import('filter_electrolab/ui/workspace-lazy'),
        import('filter_electrolab/ui/langload-lazy'),
    ]);
    await loadStrings();
    const ws = new Workspace(host, {
        circuit,
        editable: false,
        analyzer: true,
        showPresets: false,
    });
    await ws.ready;
};
