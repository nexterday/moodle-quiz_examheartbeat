# quiz_examheartbeat

Adds **Exam Heartbeat** to the **Results** menu of every quiz. It needs [`local_examheartbeat`](../README.md) and has no screens of its own.

- While learners are sitting, it opens the live dashboard.
- After everyone has finished, it opens the exam report.

**Requires `local_examheartbeat` (2026121016 or newer).** Moodle refuses to install this plugin until that plugin is present, and reports it on the plugin check screen. Install the main plugin first.

Install at `mod/quiz/report/examheartbeat`. Author: [Nexterday](https://github.com/Nexterday). GPL v3 or later.

## Without this plugin

Everything still works through `local_examheartbeat`: the quiz page button, the quiz settings menu, the course menu, or `/local/examheartbeat/monitor.php?cmid=<id>` (add `&open=report` for the report). See the main README, section *Two plugins, one product*.
