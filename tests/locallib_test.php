<?php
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

namespace assignsubmission_electrolab;

use assign;
use assign_submission_electrolab;
use assignsubmission_electrolab\privacy\provider;
use context_module;
use core_privacy\local\metadata\collection;

/**
 * Unit tests for the ElectroLab assignment submission plugin.
 *
 * @package    assignsubmission_electrolab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_electrolab
 */
final class locallib_test extends \advanced_testcase {
    /**
     * Create an assignment with ElectroLab submission enabled and an enrolled student.
     *
     * @return array{assign: assign, plugin: assign_submission_electrolab, student: \stdClass}
     */
    private function create_assign_with_electrolab(): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $instance = $this->getDataGenerator()->create_module('assign', [
            'course' => $course->id,
            'assignsubmission_electrolab_enabled' => 1,
        ]);
        $cm = get_coursemodule_from_instance('assign', $instance->id);
        $context = context_module::instance($cm->id);
        $assign = new assign($context, $cm, $course);
        $plugin = $assign->get_submission_plugin_by_type('electrolab');

        return ['assign' => $assign, 'plugin' => $plugin, 'student' => $student];
    }

    /**
     * Build a minimal valid electrolab-v1 JSON payload with the requested number of nodes.
     *
     * @param int $nodecount
     * @return string
     */
    private function sample_circuit(int $nodecount): string {
        $nodes = [];
        for ($i = 1; $i <= $nodecount; $i++) {
            $nodes[] = ['id' => 'r' . $i, 'type' => 'RESISTOR', 'x' => $i * 40, 'y' => 40];
        }
        return json_encode([
            'schema' => 'electrolab-v1',
            'nodes' => $nodes,
            'wires' => [],
        ]);
    }

    /**
     * Saving a valid circuit stores it, reports non-empty and formats the summary.
     */
    public function test_save_and_view_summary(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_electrolab();
        $submission = $assign->get_user_submission($student->id, true);

        $data = (object) [assign_submission_electrolab::FIELD => $this->sample_circuit(2)];
        $this->assertTrue($plugin->save($submission, $data));
        $this->assertFalse($plugin->is_empty($submission));

        $showviewlink = false;
        $summary = $plugin->view_summary($submission, $showviewlink);
        $this->assertTrue($showviewlink);
        $this->assertSame(get_string('summarycount', 'assignsubmission_electrolab', 2), $summary);

        // Updating the submission replaces the stored payload and component count.
        $updated = (object) [assign_submission_electrolab::FIELD => $this->sample_circuit(3)];
        $this->assertTrue($plugin->save($submission, $updated));
        $this->assertSame(
            get_string('summarycount', 'assignsubmission_electrolab', 3),
            $plugin->view_summary($submission, $showviewlink)
        );
    }

    /**
     * Empty, malformed, wrong-schema or node-less payloads are treated as empty submissions.
     */
    public function test_empty_and_invalid_payload(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_electrolab();
        $submission = $assign->get_user_submission($student->id, true);

        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [assign_submission_electrolab::FIELD => 'not-json']);
        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [
            assign_submission_electrolab::FIELD => json_encode(['schema' => 'wrong', 'nodes' => [['id' => 'r1']], 'wires' => []]),
        ]);
        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [
            assign_submission_electrolab::FIELD => json_encode(['schema' => 'electrolab-v1', 'nodes' => [], 'wires' => []]),
        ]);
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * Payloads exceeding MAX_BYTES are rejected with an error instead of saving an empty record.
     */
    public function test_oversize_payload_rejected(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_electrolab();
        $submission = $assign->get_user_submission($student->id, true);

        $label = str_repeat('a', assign_submission_electrolab::MAX_BYTES + 100);
        $huge = json_encode([
            'schema' => 'electrolab-v1',
            'nodes' => [['id' => 'n1', 'type' => 'NOTE', 'label' => $label]],
            'wires' => [],
        ]);
        $result = $plugin->save($submission, (object) [assign_submission_electrolab::FIELD => $huge]);

        $this->assertFalse($result);
        $maxkb = (int) round(assign_submission_electrolab::MAX_BYTES / 1024);
        $expected = get_string('error_toolarge', 'assignsubmission_electrolab', $maxkb);
        $this->assertSame($expected, $plugin->get_error());
    }

    /**
     * The custom starter circuit is validated, stored and handed to the page in an attribute, not in the script call.
     */
    public function test_starter_circuit(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_electrolab();
        $this->assertTrue(assign_submission_electrolab::valid_starter(''));
        $this->assertTrue(assign_submission_electrolab::valid_starter($this->sample_circuit(1)));
        $this->assertFalse(assign_submission_electrolab::valid_starter('not-json'));
        $this->assertFalse(assign_submission_electrolab::valid_starter('{"schema":"electrolab-v1","nodes":[],"wires":[]}'));

        // More than the 1024 characters Moodle accepts as arguments of js_call_amd without a debugging message.
        $circuit = $this->sample_circuit(60);
        $plugin->save_settings((object) ['assignsubmission_electrolab_startercircuit' => $circuit]);
        $this->assertSame($circuit, $plugin->get_config('startercircuit'));

        $submission = $assign->get_user_submission($student->id, true);
        $mform = new \MoodleQuickForm('test', 'post', '');
        $plugin->get_form_elements($submission, $mform, new \stdClass());
        $this->assertStringContainsString(s($circuit), $mform->getElement('assignsubmission_electrolab_host')->toHtml());

        $plugin->save($submission, (object) [assign_submission_electrolab::FIELD => $circuit]);
        $this->assertStringContainsString(s($circuit), $plugin->view($submission));
        $this->assertDebuggingNotCalled();
    }

    /**
     * Copying, removing and deleting an assignment instance manage records cleanly.
     */
    public function test_copy_remove_and_delete_instance(): void {
        global $DB;
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_electrolab();
        $first = $assign->get_user_submission($student->id, true, 0);
        $second = $assign->get_user_submission($student->id, true, 1);

        $plugin->save($first, (object) [assign_submission_electrolab::FIELD => $this->sample_circuit(1)]);

        $this->assertTrue($plugin->copy_submission($first, $second));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->remove($first));
        $this->assertTrue($plugin->is_empty($first));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->delete_instance());
        $this->assertSame(0, $DB->count_records('assignsubmission_electrolab', [
            'assignment' => $assign->get_instance()->id,
        ]));
    }

    /**
     * Preset options return blank plus all 8 localized groups covering all 122 built-in labs.
     */
    public function test_preset_options(): void {
        $groups = assign_submission_electrolab::preset_options();
        $this->assertCount(9, $groups);
        $total = 0;
        $hasohm = false;
        foreach ($groups as $items) {
            foreach ($items as $key => $label) {
                if ($key !== '') {
                    $total++;
                }
                if ($key === 'ohms_law') {
                    $hasohm = true;
                }
            }
        }
        $this->assertSame(122, $total);
        $this->assertTrue($hasohm);
    }

    /**
     * The privacy provider declares the assignsubmission_electrolab table.
     *
     * @covers \assignsubmission_electrolab\privacy\provider
     */
    public function test_privacy_metadata(): void {
        $collection = new collection('assignsubmission_electrolab');
        $result = provider::get_metadata($collection);
        $items = $result->get_collection();
        $this->assertCount(1, $items);
        $this->assertSame('assignsubmission_electrolab', $items[0]->get_name());
    }
}
