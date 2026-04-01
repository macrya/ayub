<div class="section-header">
    <div class="section-title">Directory</div>
    <button class="btn btn-primary" onclick="document.getElementById('add-student-modal').classList.add('open')">➕ Add Student</button>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Class</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $db->query("SELECT * FROM students ORDER BY name");
            while ($row = $res->fetchArray(SQLITE3_ASSOC)):
            ?>
            <tr>
                <td style="font-family: monospace; color: var(--muted)"><?= esc($row['student_id']) ?></td>
                <td style="font-weight: 500"><?= esc($row['name']) ?></td>
                <td><span class="badge badge-none"><?= esc($row['class']) ?></span></td>
                <td style="text-align:right">
                    <a href="index.php?action=delete_student&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal-overlay" id="add-student-modal">
    <div class="modal">
        <div class="modal-title">Add New Student</div>
        <form method="post" action="index.php?action=add_student">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="student_id" required>
            </div>
            <div class="form-group">
                <label>Class/Grade</label>
                <input type="text" name="class" required>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('add-student-modal').classList.remove('open')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Student</button>
            </div>
        </form>
    </div>
</div>
