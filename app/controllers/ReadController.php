<?php
/**
 * ReadController - Handles request routing and navigation for the ebook reader
 */
class ReadController {
    public $ch;
    public $active_topic_idx;
    public $chapters;
    public $active_chapter;
    public $topics;
    public $active_topic;
    public $ar_category;
    public $prev_link;
    public $next_link;
    public $is_completed = false;

    public function handleRequest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Get query parameters
        $this->ch = isset($_GET['ch']) ? intval($_GET['ch']) : 1;
        $this->active_topic_idx = isset($_GET['topic']) ? intval($_GET['topic']) : -1;

        if ($this->ch < 1 || $this->ch > 12) {
            $this->ch = 1;
        }

        // Handle toggle_complete action
        $student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : '';
        if ($student_id && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_complete') {
            $is_comp = isset($_POST['completed']) && $_POST['completed'] == 1;
            if ($is_comp) {
                mark_chapter_progress($student_id, $this->ch);
            } else {
                unmark_chapter_progress($student_id, $this->ch);
            }
            $topic_param = $this->active_topic_idx >= 0 ? "&topic={$this->active_topic_idx}" : "";
            redirect("read.php?ch={$this->ch}{$topic_param}");
        }

        if ($student_id) {
            $completed_chapters = get_student_progress($student_id);
            $this->is_completed = in_array($this->ch, $completed_chapters);
        }

        // 2. Load all chapters list for sidebar
        $this->chapters = load_chapters();

        // 3. Load active chapter details
        $this->active_chapter = isset($this->chapters[$this->ch]) ? $this->chapters[$this->ch] : null;
        if (!$this->active_chapter) {
            die("Chapter data not found.");
        }

        $this->topics = $this->active_chapter['topics'];
        $this->active_topic = null;
        if ($this->active_topic_idx >= 0 && $this->active_topic_idx < count($this->topics)) {
            $this->active_topic = $this->topics[$this->active_topic_idx];
        }

        // 4. Map chapter to AR lab category
        $cat_map = [
            1 => 'measurement', 2 => 'vectors', 3 => 'mechanics', 4 => 'mechanics', 
            5 => 'mechanics', 6 => 'mechanics', 7 => 'mechanics', 8 => 'mechanics',
            9 => 'thermo', 10 => 'electromagnetism', 11 => 'optics', 12 => 'modern'
        ];
        $this->ar_category = isset($cat_map[$this->ch]) ? $cat_map[$this->ch] : 'all';

        // 5. Dynamic Next / Prev navigation links
        $this->prev_link = $this->getNavLink($this->ch, $this->active_topic_idx, 'prev');
        $this->next_link = $this->getNavLink($this->ch, $this->active_topic_idx, 'next');
    }

    private function getNavLink($ch, $topic_idx, $direction) {
        if ($direction === 'prev') {
            if ($topic_idx > 0) {
                return "read.php?ch=$ch&topic=" . ($topic_idx - 1);
            } elseif ($topic_idx == 0) {
                return "read.php?ch=$ch"; // go to chapter main view
            } else {
                // we are on chapter view, go to prev chapter's last topic
                $prev_ch = $ch - 1;
                if ($prev_ch >= 1 && isset($this->chapters[$prev_ch])) {
                    $last_idx = count($this->chapters[$prev_ch]['topics']) - 1;
                    return "read.php?ch=$prev_ch&topic=$last_idx";
                }
            }
        } else { // next
            if ($topic_idx === -1) {
                // on chapter main view, go to topic 0
                if (count($this->chapters[$ch]['topics']) > 0) {
                    return "read.php?ch=$ch&topic=0";
                }
            } elseif ($topic_idx < count($this->chapters[$ch]['topics']) - 1) {
                return "read.php?ch=$ch&topic=" . ($topic_idx + 1);
            } else {
                // go to next chapter main view
                $next_ch = $ch + 1;
                if ($next_ch <= 12 && isset($this->chapters[$next_ch])) {
                    return "read.php?ch=$next_ch";
                }
            }
        }
        return null;
    }
}
