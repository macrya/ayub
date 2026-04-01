<div class="cards">
    <div class="card c-blue">
        <div class="card-label">Total Students</div>
        <div class="card-value"><?= $db->querySingle("SELECT COUNT(*) FROM students") ?: 0 ?></div>
        <div class="card-sub">Enrolled in system</div>
        <div class="stat-icon">👥</div>
    </div>
    <div class="card c-green">
        <div class="card-label">Today's Attendance</div>
        <div class="card-value">100%</div>
        <div class="card-sub">Estimated rate</div>
        <div class="stat-icon">✅</div>
    </div>
</div>

<div class="section-header">
    <div class="section-title">Recent Students</div>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Class</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $db->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
            while ($row = $res->fetchArray(SQLITE3_ASSOC)):
            ?>
            <tr>
                <td style="font-family: monospace; color: var(--muted)"><?= esc($row['student_id']) ?></td>
                <td style="font-weight: 500"><?= esc($row['name']) ?></td>
                <td><span class="badge badge-none"><?= esc($row['class']) ?></span></td>
            </tr>
            <?php endwhile; ?>
            <?php if (!$res->fetchArray()): ?>
            <tr><td colspan="3" style="text-align:center; padding: 24px; color: var(--muted)">No students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
