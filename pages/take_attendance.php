<div class="section-header">
    <div class="section-title">Mark Attendance</div>
    <div class="sidebar-date"><?= date('l, F j, Y') ?></div>
</div>

<form method="post" action="index.php?action=save_attendance">
    <div class="att-grid">
        <div class="att-header">
            <div class="att-cell">Student</div>
            <div class="att-cell">Present</div>
            <div class="att-cell">Absent</div>
            <div class="att-cell">Late</div>
            <div class="att-cell">Excused</div>
            <div class="att-cell">Note</div>
        </div>

        <?php
        $res = $db->query("SELECT * FROM students ORDER BY class, name");
        $currentClass = '';
        while ($row = $res->fetchArray(SQLITE3_ASSOC)):
            if ($currentClass !== $row['class']):
                $currentClass = $row['class'];
                echo '<div class="att-class-divider">' . esc($currentClass) . '</div>';
            endif;
            $sid = $row['id'];
        ?>
        <div class="att-row">
            <div class="att-cell">
                <div class="att-name"><?= esc($row['name']) ?></div>
                <div class="att-sid"><?= esc($row['student_id']) ?></div>
            </div>
            <div class="att-radio-cell">
                <label class="att-radio-label">
                    <input type="radio" name="attendance[<?= $sid ?>]" value="present" checked> ✓ Present
                </label>
            </div>
            <div class="att-radio-cell">
                <label class="att-radio-label">
                    <input type="radio" name="attendance[<?= $sid ?>]" value="absent"> ✕ Absent
                </label>
            </div>
            <div class="att-radio-cell">
                <label class="att-radio-label">
                    <input type="radio" name="attendance[<?= $sid ?>]" value="late"> ⏱️ Late
                </label>
            </div>
            <div class="att-radio-cell">
                <label class="att-radio-label">
                    <input type="radio" name="attendance[<?= $sid ?>]" value="excused"> ✉️ Excused
                </label>
            </div>
            <div class="att-note-cell">
                <input type="text" name="note[<?= $sid ?>]" placeholder="Optional note...">
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div style="margin-top:24px; text-align:right">
        <button type="submit" class="btn btn-primary">💾 Save Attendance</button>
    </div>
</form>
