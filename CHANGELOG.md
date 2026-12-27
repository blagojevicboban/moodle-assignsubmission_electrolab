# Changelog

## 0.2.0 (2026-12-27)

- Raised `MAX_BYTES` from 64 KB to 256 KB and added a localized `error_toolarge` validation message instead of silently saving an empty submission.
- Replaced the raw preset text input with a grouped `selectgroups` dropdown covering all 122 built-in ElectroLab exercises plus Blank canvas, and added an optional custom `startercircuit` JSON field, checked when the settings are saved.
- Switched `editor.js` to dynamically import `filter_electrolab/ui/workspace-lazy` and `langload-lazy`.
- Added PHPUnit test suite (`tests/locallib_test.php`) and enabled `phpunit` in GitHub Actions CI.
- Added `$plugin->source`, `$plugin->tracker`, `$plugin->documentation` in `version.php`, raised maturity to `MATURITY_BETA`, and updated `description.html` with the full 4-plugin ElectroLab family.
- Requires `filter_electrolab` 1.4.0 (`2026122702`).

## 0.1.0 (2026-12-15)

- First release: ElectroLab as an assignment submission type. Students draw, wire and simulate an electrical circuit directly in the assignment.
- The teacher opens every submission in the Moodle grader next to the rubric and the feedback.
- Settings of the assignment: pick a starting preset, and show or hide the analyser and the example circuits.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic.
- Requires filter_electrolab 2026120700.
